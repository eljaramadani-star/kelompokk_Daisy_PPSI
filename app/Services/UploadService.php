<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;
use Config\Storage;
use Throwable;

/**
 * Unified photo upload service supporting local storage (development)
 * and S3-compatible object storage (Vercel stateless container production).
 */
class UploadService
{
    private Storage $config;

    public function __construct(?Storage $config = null)
    {
        $this->config = $config ?? config(Storage::class);
    }

    /**
     * Validate and store an uploaded image file.
     *
     * @return array{ok:bool, path?:string, driver?:string, mime?:string, size?:int, original_name?:string, error?:string}
     */
    public function uploadImage(UploadedFile $file, string $subFolder = 'reports'): array
    {
        if (! $file->isValid() || $file->hasMoved()) {
            return [
                'ok'    => false,
                'error' => 'Berkas foto tidak valid atau gagal diunggah: ' . $file->getErrorString(),
            ];
        }

        $size = (int) $file->getSize();
        if ($size <= 0 || $size > $this->config->maxFileSize) {
            return [
                'ok'    => false,
                'error' => 'Ukuran foto wajib antara 1 byte hingga maksimal 5 MB.',
            ];
        }

        $tempPath = $file->getTempName();
        if (! is_file($tempPath)) {
            return [
                'ok'    => false,
                'error' => 'Berkas sementara tidak ditemukan di server.',
            ];
        }

        // Strict server-side MIME detection
        $finfo    = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = (string) $finfo->file($tempPath);
        if (! array_key_exists($realMime, $this->config->allowedMimes)) {
            return [
                'ok'    => false,
                'error' => 'Format file tidak didukung. Hanya JPG, JPEG, PNG, dan WEBP yang diizinkan.',
            ];
        }

        // Extension check
        $clientExt   = strtolower((string) $file->getClientExtension());
        $allowedExts = $this->config->allowedMimes[$realMime];
        if (! in_array($clientExt, $allowedExts, true)) {
            return [
                'ok'    => false,
                'error' => 'Ekstensi file tidak sesuai dengan isi gambar (gunakan JPG, JPEG, PNG, atau WEBP).',
            ];
        }

        // Verify file is a genuine image payload
        $imageInfo = @getimagesize($tempPath);
        if ($imageInfo === false) {
            return [
                'ok'    => false,
                'error' => 'File tidak dapat diproses sebagai gambar yang sah.',
            ];
        }

        $safeExt      = $allowedExts[0] === 'jpg' ? 'jpg' : $clientExt;
        $uniqueName   = date('Ymd_His') . '_' . bin2hex(random_bytes(10)) . '.' . $safeExt;
        $cleanFolder  = trim($subFolder, '/\\');
        $objectKey    = $cleanFolder . '/' . $uniqueName;
        $originalName = mb_substr((string) $file->getClientName(), 0, 200);

        if ($this->config->driver === 's3') {
            $s3Result = $this->putToS3($tempPath, $objectKey, $realMime);
            if (! $s3Result['ok']) {
                return $s3Result;
            }

            return [
                'ok'            => true,
                'path'          => $s3Result['url'],
                'driver'        => 's3',
                'mime'          => $realMime,
                'size'          => $size,
                'original_name' => $originalName,
            ];
        }

        // Local development storage inside public/uploads/
        $targetDir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . $this->config->localPath . DIRECTORY_SEPARATOR . $cleanFolder;
        if (! is_dir($targetDir) && ! @mkdir($targetDir, 0755, true)) {
            return [
                'ok'    => false,
                'error' => 'Gagal menyiapkan direktori penyimpanan lokal.',
            ];
        }

        try {
            $file->move($targetDir, $uniqueName, true);
        } catch (Throwable $e) {
            log_message('error', 'Local upload move failed: ' . $e->getMessage());

            return [
                'ok'    => false,
                'error' => 'Gagal menyimpan file ke penyimpanan lokal.',
            ];
        }

        return [
            'ok'            => true,
            'path'          => '/' . $this->config->localPath . '/' . $objectKey,
            'driver'        => 'local',
            'mime'          => $realMime,
            'size'          => $size,
            'original_name' => $originalName,
        ];
    }

    public function deleteFile(string $path, string $driver = 'local'): bool
    {
        if ($path === '' || str_starts_with($path, '/assets/')) {
            return false;
        }

        if ($driver === 's3') {
            $objectKey = $this->extractS3Key($path);
            if ($objectKey === '') {
                return false;
            }

            return $this->deleteFromS3($objectKey);
        }

        $localRel  = ltrim($path, '/\\');
        $fullPath  = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $localRel);
        $uploadsRoot = realpath(rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . $this->config->localPath);
        $realTarget  = realpath($fullPath);

        if ($uploadsRoot && $realTarget && str_starts_with($realTarget, $uploadsRoot) && is_file($realTarget)) {
            return @unlink($realTarget);
        }

        return false;
    }

    /**
     * Upload binary file to S3-compatible endpoint using AWS Signature Version 4.
     *
     * @return array{ok:bool, url?:string, error?:string}
     */
    private function putToS3(string $localFile, string $objectKey, string $contentType): array
    {
        if (
            $this->config->s3Endpoint === ''
            || $this->config->s3Bucket === ''
            || $this->config->s3AccessKey === ''
            || $this->config->s3SecretKey === ''
        ) {
            return [
                'ok'    => false,
                'error' => 'Konfigurasi object storage S3 belum lengkap pada environment variables.',
            ];
        }

        $payload = @file_get_contents($localFile);
        if ($payload === false) {
            return ['ok' => false, 'error' => 'Gagal membaca data foto sebelum diunggah ke object storage.'];
        }

        $response = $this->signedS3Request('PUT', $objectKey, $payload, $contentType);
        if (! $response['ok']) {
            return [
                'ok'    => false,
                'error' => 'Gagal mengunggah foto ke object storage: ' . ($response['error'] ?? 'HTTP ' . $response['status']),
            ];
        }

        $publicUrl = $this->config->s3PublicUrl !== ''
            ? $this->config->s3PublicUrl . '/' . ltrim($objectKey, '/')
            : $response['url'];

        return ['ok' => true, 'url' => $publicUrl];
    }

    private function deleteFromS3(string $objectKey): bool
    {
        if ($this->config->s3Endpoint === '' || $this->config->s3Bucket === '') {
            return false;
        }
        $res = $this->signedS3Request('DELETE', $objectKey, '', '');

        return $res['ok'];
    }

    private function extractS3Key(string $url): string
    {
        if ($this->config->s3PublicUrl !== '' && str_starts_with($url, $this->config->s3PublicUrl . '/')) {
            return substr($url, strlen($this->config->s3PublicUrl . '/'));
        }
        $parsed = parse_url($url, PHP_URL_PATH);
        if (! is_string($parsed)) {
            return '';
        }
        $trimmed = ltrim($parsed, '/');
        if ($this->config->s3PathStyle && str_starts_with($trimmed, $this->config->s3Bucket . '/')) {
            return substr($trimmed, strlen($this->config->s3Bucket . '/'));
        }

        return $trimmed;
    }

    /**
     * Execute AWS SigV4 signed request against S3-compatible storage.
     *
     * @return array{ok:bool, status:int, url:string, error?:string}
     */
    private function signedS3Request(string $method, string $objectKey, string $payload, string $contentType): array
    {
        $endpointParts = parse_url($this->config->s3Endpoint);
        $scheme        = $endpointParts['scheme'] ?? 'https';
        $host          = $endpointParts['host'] ?? '';
        $port          = isset($endpointParts['port']) ? ':' . $endpointParts['port'] : '';
        $basePath      = rtrim($endpointParts['path'] ?? '', '/');

        $encodedKey = implode('/', array_map('rawurlencode', explode('/', ltrim($objectKey, '/'))));
        if ($this->config->s3PathStyle) {
            $requestHost = $host . $port;
            $canonicalUri = $basePath . '/' . rawurlencode($this->config->s3Bucket) . '/' . $encodedKey;
        } else {
            $requestHost = $this->config->s3Bucket . '.' . $host . $port;
            $canonicalUri = $basePath . '/' . $encodedKey;
        }

        $targetUrl   = $scheme . '://' . $requestHost . $canonicalUri;
        $amzDate     = gmdate('Ymd\THis\Z');
        $dateStamp   = gmdate('Ymd');
        $payloadHash = hash('sha256', $payload);

        $headers = [
            'host'                 => $requestHost,
            'x-amz-content-sha256' => $payloadHash,
            'x-amz-date'           => $amzDate,
        ];
        if ($contentType !== '') {
            $headers['content-type'] = $contentType;
        }
        if ($method === 'PUT' && $this->config->s3Acl !== '') {
            $headers['x-amz-acl'] = $this->config->s3Acl;
        }
        ksort($headers);

        $canonicalHeaders = '';
        $signedHeaderKeys = [];
        foreach ($headers as $k => $v) {
            $canonicalHeaders   .= $k . ':' . trim($v) . "\n";
            $signedHeaderKeys[] = $k;
        }
        $signedHeaders = implode(';', $signedHeaderKeys);

        $canonicalRequest = implode("\n", [
            $method,
            $canonicalUri,
            '',
            $canonicalHeaders,
            $signedHeaders,
            $payloadHash,
        ]);

        $scope        = $dateStamp . '/' . $this->config->s3Region . '/s3/aws4_request';
        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256',
            $amzDate,
            $scope,
            hash('sha256', $canonicalRequest),
        ]);

        $kDate    = hash_hmac('sha256', $dateStamp, 'AWS4' . $this->config->s3SecretKey, true);
        $kRegion  = hash_hmac('sha256', $this->config->s3Region, $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        $authorization = sprintf(
            'AWS4-HMAC-SHA256 Credential=%s/%s, SignedHeaders=%s, Signature=%s',
            $this->config->s3AccessKey,
            $scope,
            $signedHeaders,
            $signature
        );

        $curlHeaders = ['Authorization: ' . $authorization];
        foreach ($headers as $k => $v) {
            if ($k !== 'host') {
                $curlHeaders[] = $k . ': ' . $v;
            }
        }

        $ch = curl_init($targetUrl);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $curlHeaders,
            CURLOPT_TIMEOUT        => 25,
        ]);
        if ($method === 'PUT') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        }

        $respBody = curl_exec($ch);
        $curlErr  = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlErr !== '') {
            log_message('error', 'S3 upload curl error: ' . $curlErr);

            return ['ok' => false, 'status' => 0, 'url' => $targetUrl, 'error' => $curlErr];
        }

        $ok = $httpCode >= 200 && $httpCode < 300;
        if (! $ok) {
            log_message('error', 'S3 request failed HTTP ' . $httpCode . ': ' . (string) $respBody);
        }

        return [
            'ok'     => $ok,
            'status' => $httpCode,
            'url'    => $targetUrl,
            'error'  => $ok ? null : 'HTTP ' . $httpCode,
        ];
    }
}

