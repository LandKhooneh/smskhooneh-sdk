export interface SendOtpOptions {
  to: string;
  patternCode: string;
  tokens: Record<string, string>;
}

export class SmsKhoonehClient {
  constructor(private readonly apiKey: string, private readonly baseUrl = 'https://api.smskhooneh.ir/v1') {}

  async sendOtp(options: SendOtpOptions): Promise<{ ok: boolean; messageId?: string }> {
    const res = await fetch(`${this.baseUrl}/otp/send`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-API-Key': this.apiKey,
      },
      body: JSON.stringify(options),
    });
    if (!res.ok) {
      throw new Error(`SMSKhooneh API error: ${res.status}`);
    }
    return res.json() as Promise<{ ok: boolean; messageId?: string }>;
  }
}
