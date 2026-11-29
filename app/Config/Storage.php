<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Storage extends BaseConfig
{
    /**
     * Active storage driver: 'local' or 's3'
     */
    public string $driver = 'local';

    /**
     * Relative folder inside FCPATH (public/) when driver is 'local'
     */
    public string $localPath = 'uploads';

    /**
     * Maximum upload size in bytes (5 MB)
     */
    public int $maxFileSize = 5242880;

    /**
     * Allowed MIME types and extensions
     *
     * @var array<string, list<string>>
     */
    public array $allowedMimes = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png'  => ['png'],
        'image/webp' => ['webp'],
    ];

    /**
     * S3-compatible configuration (Cloudflare R2, AWS S3, MinIO, Supabase S3)
     */
    public string $s3Endpoint = '';
    public string $s3Region = 'auto';
    public string $s3Bucket = '';
    public string $s3AccessKey = '';
    public string $s3SecretKey = '';
    public string $s3PublicUrl = '';
    public bool $s3PathStyle = true;
    public string $s3Acl = '';

    public function __construct()
    {
        parent::__construct();

        $this->driver      = strtolower((string) (getenv('STORAGE_DRIVER') ?: env('storage.driver', $this->driver)));
        $this->localPath   = trim((string) env('storage.localPath', $this->localPath), '/\\');
        $this->s3Endpoint  = rtrim((string) (getenv('S3_ENDPOINT') ?: env('storage.s3Endpoint', $this->s3Endpoint)), '/');
        $this->s3Region    = (string) (getenv('S3_REGION') ?: env('storage.s3Region', $this->s3Region));
        $this->s3Bucket    = (string) (getenv('S3_BUCKET') ?: env('storage.s3Bucket', $this->s3Bucket));
        $this->s3AccessKey = (string) (getenv('S3_ACCESS_KEY') ?: env('storage.s3AccessKey', $this->s3AccessKey));
        $this->s3SecretKey = (string) (getenv('S3_SECRET_KEY') ?: env('storage.s3SecretKey', $this->s3SecretKey));
        $this->s3PublicUrl = rtrim((string) (getenv('S3_PUBLIC_URL') ?: env('storage.s3PublicUrl', $this->s3PublicUrl)), '/');
        $this->s3PathStyle = filter_var(getenv('S3_PATH_STYLE') ?: env('storage.s3PathStyle', $this->s3PathStyle), FILTER_VALIDATE_BOOL);
        $s3Acl = getenv('S3_ACL');
        $this->s3Acl = (string) ($s3Acl !== false ? $s3Acl : env('storage.s3Acl', $this->s3Acl));
    }
}

