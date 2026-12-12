# SMSKhooneh SDK (TypeScript & PHP)

Official lightweight client SDKs for **[SMSKhooneh](https://landkhooneh.com/smskhooneh)** — Enterprise Service SMS Gateway with Blacklist Bypass & Sub-3s OTP Delivery.

## TypeScript / Node.js

```ts
import { SmsKhoonehClient } from './src/index';

const client = new SmsKhoonehClient(process.env.SMSKHOONEH_API_KEY!);
await client.sendOtp({
  to: '09120000000',
  patternCode: 'otp-verify',
  tokens: { code: '482910' },
});
```

## PHP 8.1+

```php
$client = new \LandKhooneh\SmsKhooneh\Client($_ENV['SMSKHOONEH_API_KEY']);
$client->sendOtp('09120000000', 'otp-verify', ['code' => '482910']);
```

## Portal
- Learn more at [landkhooneh.com/smskhooneh](https://landkhooneh.com/smskhooneh)
