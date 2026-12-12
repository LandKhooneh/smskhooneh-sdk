<?php
declare(strict_types=1);

namespace LandKhooneh\SmsKhooneh;

final class Client
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl = 'https://api.smskhooneh.ir/v1'
    ) {}

    public function sendOtp(string $to, string $patternCode, array $tokens): array
    {
        $ch = curl_init($this->baseUrl . '/otp/send');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-API-Key: ' . $this->apiKey,
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'to' => $to,
                'patternCode' => $patternCode,
                'tokens' => $tokens,
            ], JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT => 5,
        ]);
        $res = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ['status' => $code, 'body' => json_decode((string)$res, true)];
    }
}
