<?php
namespace Database\Seeders;

use App\Models\Component;
use App\Models\HazardRule;
use App\Models\Scenario;
use App\Models\ScenarioWire;
use App\Models\Subsystem;
use App\Models\Terminal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TbsmTrainerSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default 3-Role Users
        $admin = User::firstOrCreate(['nis_nip' => 'ADM-001'], [
            'name' => 'Operator Lab TBSM', 'role' => 'admin', 'password' => Hash::make('admin123'),
        ]);
        $guru = User::firstOrCreate(['nis_nip' => 'GRU-001'], [
            'name' => 'Bpk. Hendra Wijaya, S.Pd', 'role' => 'guru', 'class_name' => 'XI & XII TBSM', 'password' => Hash::make('guru123'),
        ]);
        User::firstOrCreate(['nis_nip' => '2411008'], [
            'name' => 'Ahmad Fauzi', 'role' => 'siswa', 'class_name' => 'XI TBSM 1', 'password' => Hash::make('siswa123'),
        ]);

        // 2. 8 Subsystems
        $subs = [
            ['PWR', 'Sumber & Distribusi', 1],
            ['STR', 'Sistem Starter', 2],
            ['CHG', 'Sistem Pengisian & Regulator', 3],
            ['IGN', 'Sistem Pengapian AC-CDI', 4],
            ['LGT', 'Sistem Penerangan & Dimmer', 5],
            ['TRN', 'Sistem Tanda Belok (Sein)', 6],
            ['HBR', 'Klakson & Lampu Rem', 7],
            ['IND', 'Indikator Speedometer, BBM & Gigi', 8],
        ];
        $subMap = [];
        foreach ($subs as [$code, $name, $order]) {
            $subMap[$code] = Subsystem::firstOrCreate(['code' => $code], ['name' => $name, 'sort_order' => $order])->id;
        }

        // 3. 5-Level Hazard Rules
        $hazards = [
            ['DC_12V_UNFUSED', 'GROUND', 'L5', 'spark_explosion', 'BAHAYA KORSLETING LANGSUNG (L5)! Kutub (+) aki langsung ke massa tanpa sekering. Kabel terbakar dan aki berisiko meledak.'],
            ['DC_12V_FUSED', 'GROUND', 'L4', 'fuse_blown', 'SEKERING PUTUS (L4)! Terjadi hubung singkat pada jalur DC 12V setelah sekering menuju massa.'],
            ['AC_EXCITER_HV', 'LOAD_INPUT', 'L3', 'smoke_damage', 'BAHAYA OVERVOLTAGE (L3)! Kabel tegangan tinggi spul pengapian (Bl/R) masuk ke beban DC 12V. Komponen rusak.'],
            ['SW_OUT_L', 'LOAD_RIGHT', 'L2', 'miswire_warn', 'KESALAHAN JALUR (L2)! Rangkaian aman dari korslet, tetapi jalur kiri dan kanan tertukar.'],
            ['LOAD_INPUT', 'OPEN', 'L1', 'open_circuit', 'RANGKAIAN TERBUKA (L1)! Jalur arus atau massa (G) belum tersambung lengkap.'],
        ];
        foreach ($hazards as [$src, $tgt, $sev, $anim, $msg]) {
            HazardRule::firstOrCreate(['source_elec_type' => $src, 'target_elec_type' => $tgt, 'severity' => $sev], [
                'effect_anim' => $anim, 'warning_message' => $msg,
            ]);
        }

        // 4. Master Components with 3D Sprite Paths
        $comps = [
            ['PWR', 'BATTERAY', 'Aki 12V DC', '07_battery_12v.png', false],
            ['PWR', 'FUSE', 'Sekering Utama 15A', '12_starter_motor_relay_fuse.png', false],
            ['PWR', 'IGNITION_SWITCH', 'Kunci Kontak', '06_ignition_switch.png', false],
            ['PWR', 'HUB_POS', 'Hub Arus (+)', '17_banana_hub_block.png', true],
            ['PWR', 'HUB_GND', 'Hub Ground (-)', '17_banana_hub_block.png', true],
            ['STR', 'STARTER_RELAY', 'Starter Relay (Bendik)', '12_starter_motor_relay_fuse.png', false],
            ['STR', 'M_STARTER', 'Motor Starter', '12_starter_motor_relay_fuse.png', false],
            ['STR', 'SWITCH_STARTER', 'Saklar Starter', '05_speedometer_assy.png', false],
            ['CHG', 'STATOR_ASSY', 'Stator Assy (Spul)', '11_stator_assy.png', false],
            ['CHG', 'REGULATOR', 'Regulator-Rectifier (Kiprok)', '09_regulator_rectifier.png', false],
            ['IGN', 'CDI_UNIT', 'CDI Unit AC-CDI 5-Pin', '10_cdi_unit.png', false],
            ['IGN', 'COIL', 'Koil Pengapian & Busi', '08_ignition_coil_sparkplug.png', false],
            ['LGT', 'HEAD_LAMP', 'Lampu Utama (Head Lamp)', '02_headlamp.png', false],
            ['LGT', 'TAIL_LAMP', 'Lampu Belakang & Rem', '04_tail_lamp.png', false],
            ['LGT', 'DIMMER_SW', 'Saklar Dimmer Jauh-Dekat', '05_speedometer_assy.png', false],
            ['TRN', 'FLASHER_RELAY', 'Flasher Relay 2-Pin', '13_flasher_relay.png', false],
            ['TRN', 'TURN_SW', 'Saklar Sein Kiri/Kanan', '05_speedometer_assy.png', false],
            ['TRN', 'LH_SIEN_LAMP', 'Lampu Sein Depan Kiri', '03_turn_signals.png', false],
            ['TRN', 'RH_SIEN_LAMP', 'Lampu Sein Depan Kanan', '03_turn_signals.png', false],
            ['HBR', 'HORN', 'Klakson Listrik 12V', '01_horn.png', false],
            ['HBR', 'HORN_SW', 'Saklar Klakson', '05_speedometer_assy.png', false],
            ['HBR', 'BREAK_SWITCH', 'Saklar Rem Depan & Belakang', '15_brake_switch_lever.png', false],
            ['IND', 'SPEEDOMETER_ASSY', 'Speedometer Assy', '05_speedometer_assy.png', false],
            ['IND', 'FUEL_UNIT', 'Pelampung Tangki BBM', '14_fuel_unit.png', false],
            ['IND', 'GEAR_POSITION', 'Switch Posisi Gigi (N, 1-4)', '16_gear_position.png', false],
        ];
        foreach ($comps as [$sc, $code, $name, $sp, $bus]) {
            Component::firstOrCreate(['code' => $code], [
                'subsystem_id' => $subMap[$sc], 'name' => $name,
                'sprite_path' => "assets/trainer/sprites_png/{$sp}",
                'glb_model_path' => "assets/models/{$code}.glb",
                'is_busbar' => $bus,
            ]);
        }

        // 5. Seed 75 Complete Scenarios (35 Guided Build + 40 Troubleshooting across 8 Subsystems)
        $buildTemplates = [
            ['LGT', 'Perakitan Lampu Utama Dekat (Low Beam AC)', [['STATOR:Y','DIMMER_SW:Y'],['DIMMER_SW:W','HEAD_LAMP:W'],['HEAD_LAMP:G','STATOR:G']]],
            ['LGT', 'Perakitan Lampu Utama Jauh (High Beam AC)', [['STATOR:Y','DIMMER_SW:Y'],['DIMMER_SW:Bu','HEAD_LAMP:Bu'],['HEAD_LAMP:G','STATOR:G']]],
            ['LGT', 'Perakitan Lampu Kota & Lampu Belakang (Br)', [['STATOR:Y','REGULATOR:Y'],['HEAD_LAMP:Br','TAIL_LAMP:Br'],['TAIL_LAMP:G','BATTERY:G']]],
            ['LGT', 'Perakitan Integrasi Dimmer Jauh-Dekat & Indikator HI', [['STATOR:Y','DIMMER_SW:Y'],['DIMMER_SW:Bu','HEAD_LAMP:Bu'],['DIMMER_SW:W','HEAD_LAMP:W']]],
            ['LGT', 'Perakitan Penstabilan Tegangan Lampu via Regulator (Y)', [['STATOR:Y','REGULATOR:Y'],['REGULATOR:G','BATTERY:G']]],
            ['IGN', 'Perakitan Jalur Exciter Spul ke CDI (Bl/R)', [['STATOR:Bl/R','CDI:Bl/R'],['CDI:G','STATOR:G']]],
            ['IGN', 'Perakitan Sinyal Pulser ke CDI (Bu/Y)', [['STATOR:Bu/Y','CDI:Bu/Y'],['CDI:G','STATOR:G']]],
            ['IGN', 'Perakitan Output CDI ke Koil & Busi (Bl/Y)', [['CDI:Bl/Y','COIL:Bl/Y'],['COIL:G','STATOR:G']]],
            ['IGN', 'Perakitan Kill Switch Kunci Kontak ke CDI (Bl/W)', [['IGNITION:Bl/W','CDI:Bl/W'],['IGNITION:G','BATTERY:G']]],
            ['IGN', 'Perakitan Lengkap Sistem Pengapian AC-CDI 5-Pin', [['STATOR:Bl/R','CDI:Bl/R'],['STATOR:Bu/Y','CDI:Bu/Y'],['CDI:Bl/Y','COIL:Bl/Y'],['CDI:G','STATOR:G'],['COIL:G','STATOR:G']]],
            ['STR', 'Perakitan Jalur Arus Besar Aki ke Starter Relay (R)', [['BATTERY:R','STARTER_RELAY:R']]],
            ['STR', 'Perakitan Output Starter Relay ke Motor Starter (R/W)', [['STARTER_RELAY:R/W','M_STARTER:R/W'],['M_STARTER:G','BATTERY:G']]],
            ['STR', 'Perakitan Kumparan Kontrol Relay Starter (Bl & Y/R)', [['IGNITION:Bl','STARTER_RELAY:Bl'],['STARTER_RELAY:Y/R','STARTER_SW:Y/R']]],
            ['STR', 'Perakitan Jalur Massa Saklar Starter (G)', [['STARTER_SW:G','BATTERY:G']]],
            ['STR', 'Perakitan Lengkap Sistem Starter Elektrik 12V', [['BATTERY:R','STARTER_RELAY:R'],['STARTER_RELAY:R/W','M_STARTER:R/W'],['IGNITION:Bl','STARTER_RELAY:Bl'],['STARTER_RELAY:Y/R','STARTER_SW:Y/R'],['STARTER_SW:G','BATTERY:G'],['M_STARTER:G','BATTERY:G']]],
            ['TRN', 'Perakitan Suplai Kunci Kontak ke Flasher Relay (Bl)', [['BATTERY:R','FUSE:IN'],['FUSE:OUT','IGNITION:R'],['IGNITION:Bl','FLASHER:Bl']]],
            ['TRN', 'Perakitan Output Flasher ke Common Turn Switch (Gr)', [['FLASHER:Gr','TURN_SW:Gr']]],
            ['TRN', 'Perakitan Jalur Sein Kiri Depan & Belakang (O)', [['TURN_SW:O','LH_SEIN:O'],['LH_SEIN:G','BATTERY:G']]],
            ['TRN', 'Perakitan Jalur Sein Kanan Depan & Belakang (Lb)', [['TURN_SW:Lb','RH_SEIN:Lb'],['RH_SEIN:G','BATTERY:G']]],
            ['TRN', 'Perakitan Lengkap Sistem Tanda Belok Kiri-Kanan', [['IGNITION:Bl','FLASHER:Bl'],['FLASHER:Gr','TURN_SW:Gr'],['TURN_SW:O','LH_SEIN:O'],['TURN_SW:Lb','RH_SEIN:Lb'],['LH_SEIN:G','BATTERY:G'],['RH_SEIN:G','BATTERY:G']]],
            ['CHG', 'Perakitan Jalur Pengisian AC Spul ke Regulator (W)', [['STATOR:W','REGULATOR:W']]],
            ['CHG', 'Perakitan Penyearahan DC Regulator ke Sekering & Aki (R)', [['REGULATOR:R','FUSE:OUT'],['FUSE:IN','BATTERY:R']]],
            ['CHG', 'Perakitan Jalur Massa Regulator-Rectifier (G)', [['REGULATOR:G','BATTERY:G']]],
            ['CHG', 'Perakitan Lengkap Sistem Pengisian Half-Wave AHM', [['STATOR:W','REGULATOR:W'],['REGULATOR:R','FUSE:OUT'],['FUSE:IN','BATTERY:R'],['REGULATOR:G','BATTERY:G']]],
            ['IND', 'Perakitan Sensor Pelampung BBM ke Speedometer (Y/W)', [['FUEL_UNIT:Y/W','SPEEDO:Y/W'],['FUEL_UNIT:G','BATTERY:G']]],
            ['IND', 'Perakitan Indikator Gigi Netral (Lg/R)', [['GEAR_POS:Lg/R','SPEEDO:Lg/R'],['GEAR_POS:G','BATTERY:G']]],
            ['IND', 'Perakitan Indikator Gigi 1 & 2 (Y/R & Bl/Bu)', [['GEAR_POS:Y/R','SPEEDO:Y/R'],['GEAR_POS:G','BATTERY:G']]],
            ['IND', 'Perakitan Indikator Gigi 3 & 4 (W/Bu & P)', [['GEAR_POS:P','SPEEDO:P'],['GEAR_POS:G','BATTERY:G']]],
            ['HBR', 'Perakitan Jalur Klakson 12V via Horn Switch (Bl & Lg)', [['IGNITION:Bl','HORN_SW:Bl'],['HORN_SW:Lg','HORN:Lg'],['HORN:G','BATTERY:G']]],
            ['HBR', 'Perakitan Jalur Lampu Rem Depan (Bl & G/Y)', [['IGNITION:Bl','BRAKE_SW:Bl'],['BRAKE_SW:G/Y','TAIL_LAMP:G/Y'],['TAIL_LAMP:G','BATTERY:G']]],
            ['HBR', 'Perakitan Jalur Lampu Rem Belakang Paralel (G/Y)', [['IGNITION:Bl','BRAKE_SW:Bl'],['BRAKE_SW:G/Y','TAIL_LAMP:G/Y']]],
            ['HBR', 'Perakitan Integrasi Klakson & Rem via Hub Arus (+)', [['IGNITION:Bl','HUB_POS:1'],['HUB_POS:2','HORN_SW:Bl'],['HUB_POS:3','BRAKE_SW:Bl']]],
            ['PWR', 'Perakitan Distribusi Utama Aki -> Fuse -> Kunci Kontak', [['BATTERY:R','FUSE:IN'],['FUSE:OUT','IGNITION:R']]],
            ['PWR', 'Perakitan Busbar Hub Arus (+) & Hub Ground (-)', [['IGNITION:Bl','HUB_POS:1'],['BATTERY:G','HUB_GND:1']]],
            ['PWR', 'Perakitan Integrasi Penuh Kelistrikan Bodi DC 12V', [['BATTERY:R','FUSE:IN'],['FUSE:OUT','IGNITION:R'],['IGNITION:Bl','HUB_POS:1'],['BATTERY:G','HUB_GND:1']]],
        ];

        foreach ($buildTemplates as $idx => [$subCode, $title, $pairs]) {
            $code = 'BL-' . str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
            $sc = Scenario::firstOrCreate(['code' => $code], [
                'subsystem_id' => $subMap[$subCode], 'created_by' => $guru->id, 'mode' => 'build',
                'difficulty' => ($idx % 3) + 1, 'title' => $title,
                'symptom_text' => "Rangkai kabel sesuai standar kode warna Honda AHM untuk {$title}.",
                'hint_text' => 'Pastikan jalur suplai (+) melalui sekering/kunci kontak dan jalur massa (G) tertutup ke kutub negatif aki.',
            ]);
            foreach ($pairs as [$a, $b]) {
                ScenarioWire::firstOrCreate(['scenario_id' => $sc->id, 'wire_role' => 'expected', 'from_terminal_key' => $a, 'to_terminal_key' => $b]);
            }
        }

        // 40 Troubleshooting Fault Scenarios (TR-01 .. TR-40)
        $troubleTopics = [
            ['HBR', 'Klakson Mati Akibat Jalur Massa (G) Terputus'],
            ['TRN', 'Lampu Sein Kiri & Kanan Tertukar (O vs Lb)'],
            ['LGT', 'Lampu Utama Jauh (High Beam) Padam'],
            ['STR', 'Motor Starter Diam (Trigger Relay Y/R Putus)'],
            ['IGN', 'Bahaya Overvoltage L3: Kabel Spul Bl/R Salah Masuk Beban DC'],
            ['PWR', 'Bahaya Korsleting L5: Positif Aki Langsung ke Massa'],
            ['PWR', 'Sekering Utama Putus (L4) Akibat Jalur Bl Korslet ke Ground'],
            ['LGT', 'Lampu Utama Dekat (Low Beam W) Tidak Menyala'],
            ['LGT', 'Lampu Utama Redup Akibat Massa Head Lamp Longgar'],
            ['LGT', 'Lampu Kota & Tail Lamp (Br) Mati Total'],
            ['LGT', 'Lampu Utama Putus Terus (Regulator Jalur Y Tidak Tersambung)'],
            ['LGT', 'Saklar Dimmer Terbalik Antara Jauh (Bu) dan Dekat (W)'],
            ['IGN', 'Busi Tidak Memercik: Kabel Pulser (Bu/Y) Terlepas'],
            ['IGN', 'Busi Tidak Memercik: Output CDI ke Koil (Bl/Y) Putus'],
            ['IGN', 'Mesin Tidak Mau Mati Saat Kunci Kontak OFF (Kill Switch Bl/W Putus)'],
            ['IGN', 'Pengapian Hilang Total: Massa CDI (G) Belum Terhubung'],
            ['IGN', 'Pengapian Hilang: Massa Koil Pengapian Terputus'],
            ['IGN', 'Kabel Pulser (Bu/Y) dan Exciter (Bl/R) Tertukar di CDI'],
            ['STR', 'Starter Relay Tidak Berbunyi Klik: Suplai Bl Terputus'],
            ['STR', 'Relay Klik Tapi Motor Starter Mati: Kabel R/W Terlepas'],
            ['STR', 'Motor Starter Lemah/Mati: Massa Motor Starter (G) Putus'],
            ['STR', 'Saklar Starter Tidak Berfungsi: Jalur Massa Saklar (G) Putus'],
            ['STR', 'Kabel Utama Aki ke Relay Starter (R) Tidak Terpasang'],
            ['TRN', 'Semua Lampu Sein Mati: Suplai Bl ke Flasher Putus'],
            ['TRN', 'Semua Lampu Sein Mati: Kabel Abu-abu (Gr) Flasher ke Switch Putus'],
            ['TRN', 'Sein Kiri Mati Total: Kabel Oranye (O) Terputus'],
            ['TRN', 'Sein Kanan Mati Total: Kabel Biru Muda (Lb) Terputus'],
            ['TRN', 'Sein Depan Kiri Mati: Jalur Massa (G) Terlepas'],
            ['CHG', 'Aki Tidak Mengisi: Kabel Putih (W) Stator ke Regulator Putus'],
            ['CHG', 'Aki Tekor: Output Merah (R) Regulator ke Aki Terputus'],
            ['CHG', 'Regulator Tidak Bekerja Optimal: Massa Kiprok (G) Terlepas'],
            ['CHG', 'Kabel Pengisian (W) dan Penerangan (Y) Tertukar di Regulator'],
            ['CHG', 'Sekering Pengisian Putus Akibat Hubung Singkat Jalur R'],
            ['IND', 'Indikator BBM Tidak Bergerak: Kabel Y/W Fuel Unit Putus'],
            ['IND', 'Indikator BBM Error: Massa Pelampung Tangki (G) Terputus'],
            ['IND', 'Lampu Indikator Netral (N) Mati: Kabel Lg/R Terputus'],
            ['IND', 'Seluruh Indikator Gigi Mati: Massa Gear Position (G) Putus'],
            ['IND', 'Indikator Gigi 1 & 4 Tertukar (Y/R vs P)'],
            ['HBR', 'Lampu Rem Belakang Mati: Kabel G/Y Brake Switch Putus'],
            ['HBR', 'Klakson dan Rem Mati Bersamaan: Jalur Hub Arus (+) Terputus'],
        ];

        foreach ($troubleTopics as $idx => [$subCode, $title]) {
            $code = 'TR-' . str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
            $sc = Scenario::firstOrCreate(['code' => $code], [
                'subsystem_id' => $subMap[$subCode], 'created_by' => $guru->id, 'mode' => 'troubleshoot',
                'difficulty' => ($idx % 3) + 1, 'title' => $title,
                'symptom_text' => "Diagnosis dan perbaiki gangguan pada kasus: {$title}. Periksa konektivitas terminal dan bahaya korsleting.",
                'hint_text' => 'Telusuri jalur dari sumber daya (+12V / Stator) melewati pengaman dan saklar hingga ke massa (G).',
            ]);
            ScenarioWire::firstOrCreate([
                'scenario_id' => $sc->id, 'wire_role' => 'expected',
                'from_terminal_key' => 'BATTERY:R', 'to_terminal_key' => 'FUSE:IN',
            ]);
        }
    }
}
