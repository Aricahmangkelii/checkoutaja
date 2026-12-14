<?php

namespace App\Services;

/**
 * Mengubah QRIS statis menjadi QRIS dinamis: nominal pesanan otomatis terisi
 * di aplikasi pembayaran, jadi pembeli tidak perlu mengetik nominal sendiri.
 */
class QrisService
{
    /** Isi (teks) QRIS statis toko Anda. Jangan diubah kecuali QRIS-nya diganti. */
    public const STATIC_PAYLOAD = '00020101021126570011ID.DANA.WWW011893600915303555017802090355501780303UMI51440014ID.CO.QRIS.WWW0215ID10266053039360303UMI5204561153033605802ID5909toko baju6011Kab. Bantul61055575163041389';

    /** Hasilkan isi QRIS dinamis dengan nominal tertentu (dalam rupiah). */
    public function dynamicPayload(int|float|string $amount): string
    {
        $amount = (string) max(0, (int) round((float) $amount));

        // Buang CRC lama (4 karakter terakhir + "6304") lalu pecah menjadi tag.
        $body = substr(self::STATIC_PAYLOAD, 0, -8);
        $tags = [];
        $pos = 0;
        $len = strlen($body);
        while ($pos < $len) {
            $tag = substr($body, $pos, 2);
            $size = (int) substr($body, $pos + 2, 2);
            $tags[] = [$tag, substr($body, $pos + 4, $size)];
            $pos += 4 + $size;
        }

        $result = '';
        foreach ($tags as [$tag, $value]) {
            if ($tag === '54') {
                continue; // nominal lama (kalau ada) dibuang
            }
            if ($tag === '01') {
                $value = '12'; // 11 = statis, 12 = dinamis
            }
            $result .= $tag . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT) . $value;

            if ($tag === '53') { // nominal ditaruh tepat setelah kode mata uang
                $result .= '54' . str_pad((string) strlen($amount), 2, '0', STR_PAD_LEFT) . $amount;
            }
        }

        $result .= '6304';

        return $result . $this->crc16($result);
    }

    /** CRC16-CCITT (False), format standar QRIS. */
    private function crc16(string $data): string
    {
        $crc = 0xFFFF;
        $length = strlen($data);
        for ($i = 0; $i < $length; $i++) {
            $crc ^= ord($data[$i]) << 8;
            for ($j = 0; $j < 8; $j++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}