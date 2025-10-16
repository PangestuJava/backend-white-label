<?php

namespace Database\Seeders\Data;

use App\Models\ChannelSetting;
use Illuminate\Database\Seeder;

class ChannelSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ChannelSetting::firstOrCreate([
            'payment_type' => 'bank_transfer',
            'name' => 'CIMB Niaga',
        ], [
            'value_type' => 'nominal',
            'real_value' => 4440,
            'value' => 6000,
            'payment_config' => json_encode([
                'payment_type' => 'bank_transfer',
                'bank_transfer' => [
                    'bank' => 'cimb'
                ],
                'custom_expiry' => [
                    'expiry_duration' => 20,
                    'unit' => 'minute'
                ]
            ]),
            'image' => 'path/to/cimb_image',
        ]);

        // Menambahkan data untuk permata
        ChannelSetting::firstOrCreate([
            'payment_type' => 'bank_transfer',
            'name' => 'Permata',
        ], [
            'value_type' => 'nominal',
            'real_value' => 4440,
            'value' => 6000,
            'payment_config' => json_encode([
                'payment_type' => 'permata',
                'custom_expiry' => [
                    'expiry_duration' => 20,
                    'unit' => 'minute'
                ]
            ]),
            'image' => 'path/to/permata_image',
        ]);

        // Menambahkan data untuk echannel
        ChannelSetting::firstOrCreate([
            'payment_type' => 'bank_transfer',
            'name' => 'Mandiri',
        ], [
            'value_type' => 'nominal',
            'real_value' => 4440,
            'value' => 6000,
            'payment_config' => json_encode([
                'payment_type' => 'echannel',
                'echannel' => [
                    'bill_info1' => 'Payment:',
                    'bill_info2' => 'Online purchase'
                ],
                'custom_expiry' => [
                    'expiry_duration' => 20,
                    'unit' => 'minute'
                ]
            ]),
            'image' => 'path/to/echannel_image',
        ]);

        // Menambahkan data untuk bank transfer bri
        ChannelSetting::firstOrCreate([
            'payment_type' => 'bank_transfer',
            'name' => 'BRI',
        ], [
            'value_type' => 'nominal',
            'real_value' => 4440,
            'value' => 6000,
            'payment_config' => json_encode([
                'payment_type' => 'bank_transfer',
                'bank_transfer' => [
                    'bank' => 'bri'
                ],
                'custom_expiry' => [
                    'expiry_duration' => 20,
                    'unit' => 'minute'
                ]
            ]),
            'image' => 'path/to/bri_image',
        ]);

        // Menambahkan data untuk bank transfer bni
        ChannelSetting::firstOrCreate([
            'payment_type' => 'bank_transfer',
            'name' => 'BNI',
        ], [
            'value_type' => 'nominal',
            'real_value' => 4440,
            'value' => 6000,
            'payment_config' => json_encode([
                'payment_type' => 'bank_transfer',
                'bank_transfer' => [
                    'bank' => 'bni'
                ],
                'custom_expiry' => [
                    'expiry_duration' => 20,
                    'unit' => 'minute'
                ]
            ]),
            'image' => 'path/to/bni_image',
        ]);

        // Menambahkan data untuk bank transfer bca
        ChannelSetting::firstOrCreate([
            'payment_type' => 'bank_transfer',
            'name' => 'BCA',
        ], [
            'value_type' => 'nominal',
            'real_value' => 4440,
            'value' => 6000,
            'payment_config' => json_encode([
                'payment_type' => 'bank_transfer',
                'bank_transfer' => [
                    'bank' => 'bca'
                ],
                'custom_expiry' => [
                    'expiry_duration' => 20,
                    'unit' => 'minute'
                ]
            ]),
            'image' => 'path/to/bca_image',
        ]);

        ChannelSetting::firstOrCreate([
            'payment_type' => 'qr',
            'name' => 'QRIS',
        ], [
            'value_type' => 'percent',
            'real_value' => 0.7,
            'value' => 0.7,
            'payment_config' => json_encode([
                'payment_type' => 'gopay',
                'custom_expiry' => [
                    'expiry_duration' => 20,
                    'unit' => 'minute'
                ]
            ]),
            'image' => 'path/to/bca_image',
        ]);

        ChannelSetting::firstOrCreate([
            'payment_type' => 'e_wallet',
            'name' => 'Gopay',
        ], [
            'value_type' => 'percent',
            'real_value' => 0.7,
            'value' => 1.5,
            'payment_config' => json_encode([
                'payment_type' => 'gopay',
                'custom_expiry' => [
                    'expiry_duration' => 20,
                    'unit' => 'minute'
                ]
            ]),
            'image' => 'path/to/bca_image',
        ]);
    }
}
