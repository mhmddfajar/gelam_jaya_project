<?php

namespace Database\Seeders;

use App\Models\LetterType;
use App\Models\LetterTypeRequirement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LetterTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'code' => 'SKU',
                'name' => 'Surat Keterangan Usaha',
                'description' => 'Surat keterangan resmi yang menerangkan bahwa pemohon benar memiliki dan menjalankan kegiatan usaha di wilayah Desa Gelam Jaya.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, dengan ini menerangkan bahwa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{tempat_tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{jenis_kelamin}}</td></tr>
    <tr><td>Agama</td><td>:</td><td>{{agama}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{pekerjaan}}</td></tr>
    <tr><td>Alamat Domisili</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Berdasarkan catatan dan sepengetahuan kami, nama tersebut di atas benar merupakan warga Desa {{nama_desa}} yang memiliki dan menjalankan kegiatan usaha dengan rincian sebagai berikut:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Usaha</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{form.nama_usaha}}</strong></td></tr>
    <tr><td>Jenis / Bidang Usaha</td><td>:</td><td>{{form.jenis_usaha}}</td></tr>
    <tr><td>Alamat Tempat Usaha</td><td>:</td><td>{{form.alamat_usaha}}</td></tr>
</table>
<p>Surat keterangan ini diberikan atas dasar keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KTP Pemohon',
                    'Kartu Keluarga (KK)',
                    'Foto Tempat Usaha',
                ],
                'form_fields' => [
                    [
                        'name' => 'nama_usaha',
                        'key' => 'nama_usaha',
                        'label' => 'Nama Usaha',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'jenis_usaha',
                        'key' => 'jenis_usaha',
                        'label' => 'Jenis / Bidang Usaha',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'alamat_usaha',
                        'key' => 'alamat_usaha',
                        'label' => 'Alamat Tempat Usaha',
                        'type' => 'textarea',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SKD',
                'name' => 'Surat Keterangan Domisili',
                'description' => 'Surat keterangan yang menyatakan tempat tinggal atau domisili sah seorang warga di lingkungan Desa Gelam Jaya.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, dengan ini menerangkan bahwa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{tempat_tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{jenis_kelamin}}</td></tr>
    <tr><td>Agama</td><td>:</td><td>{{agama}}</td></tr>
    <tr><td>Status Perkawinan</td><td>:</td><td>{{status_perkawinan}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{pekerjaan}}</td></tr>
    <tr><td>Alamat KTP</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Bahwa nama yang bersangkutan tersebut di atas saat ini benar-benar berdomisili dan bertempat tinggal di wilayah Desa {{nama_desa}} pada alamat berikut:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Alamat Domisili Saat Ini</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{form.alamat_domisili}}</strong></td></tr>
</table>
<p>Surat keterangan domisili ini diberikan kepada yang bersangkutan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KTP Pemohon',
                    'Kartu Keluarga (KK)',
                    'Surat Pengantar RT/RW',
                ],
                'form_fields' => [
                    [
                        'name' => 'alamat_domisili',
                        'key' => 'alamat_domisili',
                        'label' => 'Alamat Domisili Saat Ini',
                        'type' => 'textarea',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'keperluan',
                        'key' => 'keperluan',
                        'label' => 'Keperluan Surat',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SKTM',
                'name' => 'Surat Keterangan Tidak Mampu',
                'description' => 'Surat keterangan kondisi ekonomi keluarga kurang mampu untuk pengajuan beasiswa pendidikan, bantuan kesehatan, atau bantuan sosial.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, dengan ini menerangkan bahwa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{tempat_tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{jenis_kelamin}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{pekerjaan}}</td></tr>
    <tr><td>Alamat Domisili</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Berdasarkan pengamatan lapangan dan catatan administrasi kependudukan desa, nama tersebut di atas benar berasal dari keluarga yang berpenghasilan rendah / kurang mampu secara ekonomi dengan rincian sebagai berikut:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Penghasilan Per Bulan</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{form.penghasilan_bulanan}}</strong></td></tr>
</table>
<p>Surat keterangan tidak mampu ini diberikan kepada yang bersangkutan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat keterangan ini kami buat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KTP Pemohon',
                    'Kartu Keluarga (KK)',
                    'Surat Pengantar RT/RW',
                ],
                'form_fields' => [
                    [
                        'name' => 'keperluan',
                        'key' => 'keperluan',
                        'label' => 'Keperluan Pengajuan',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'Beasiswa Pendidikan',
                            'Bantuan Kesehatan / BPJS',
                            'Bantuan Sosial',
                            'Keringanan Biaya Rumah Sakit',
                            'Lainnya',
                        ],
                    ],
                    [
                        'name' => 'penghasilan_bulanan',
                        'key' => 'penghasilan_bulanan',
                        'label' => 'Penghasilan Per Bulan (Rp)',
                        'type' => 'number',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SKCK',
                'name' => 'Surat Pengantar SKCK',
                'description' => 'Surat pengantar rekomendasi permohonan penerbitan Surat Keterangan Catatan Kepolisian di Polsek / Polres setempat.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, dengan ini menerangkan bahwa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{tempat_tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{jenis_kelamin}}</td></tr>
    <tr><td>Agama</td><td>:</td><td>{{agama}}</td></tr>
    <tr><td>Status Perkawinan</td><td>:</td><td>{{status_perkawinan}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{pekerjaan}}</td></tr>
    <tr><td>Alamat Domisili</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Bahwa sepanjang pengetahuan dan catatan kami di Desa {{nama_desa}}, orang tersebut di atas berkelakuan baik, tidak sedang tersangkut perkara kriminal/pidana, serta tidak pernah melanggar hukum dan norma kemasyarakatan.</p>
<p>Surat pengantar ini diberikan sebagai rekomendasi untuk permohonan penerbitan Surat Keterangan Catatan Kepolisian (SKCK) di Kepolisian setempat guna keperluan: <strong>{{form.keperluan_skck}}</strong> ({{keperluan}}).</p>
<p>Demikian surat pengantar ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KTP Pemohon',
                    'Kartu Keluarga (KK)',
                    'Akta Kelahiran / Ijazah',
                ],
                'form_fields' => [
                    [
                        'name' => 'keperluan_skck',
                        'key' => 'keperluan_skck',
                        'label' => 'Keperluan Pembuatan SKCK',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SKBM',
                'name' => 'Surat Keterangan Belum Menikah',
                'description' => 'Surat keterangan yang menyatakan bahwa pemohon berstatus belum pernah menikah (lajang) secara sah.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, dengan ini menerangkan bahwa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{tempat_tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{jenis_kelamin}}</td></tr>
    <tr><td>Agama</td><td>:</td><td>{{agama}}</td></tr>
    <tr><td>Status Perkawinan</td><td>:</td><td>{{status_perkawinan}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{pekerjaan}}</td></tr>
    <tr><td>Alamat Domisili</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Berdasarkan data kependudukan dan sepengetahuan kami hingga tanggal surat ini diterbitkan, nama tersebut di atas berstatus <strong>BELUM PERNAH MENIKAH</strong> secara sah baik menurut hukum agama maupun hukum perkawinan Republik Indonesia.</p>
<p>Surat keterangan ini diberikan kepada yang bersangkutan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KTP Pemohon',
                    'Kartu Keluarga (KK)',
                    'Surat Pengantar RT/RW',
                ],
                'form_fields' => [
                    [
                        'name' => 'keperluan',
                        'key' => 'keperluan',
                        'label' => 'Keperluan Surat',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SKK',
                'name' => 'Surat Keterangan Kematian',
                'description' => 'Surat keterangan resmi atas peristiwa meninggalnya warga untuk pengurusan dokumen administrasi kependudukan dan waris.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, menerangkan bahwa berdasarkan laporan dari:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Pelapor</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK Pelapor</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Alamat Pelapor</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Telah melaporkan bahwa telah meninggal dunia seorang warga dengan identitas:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Almarhum / Almarhumah</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{form.nama_almarhum}}</strong></td></tr>
    <tr><td>Tanggal Kematian</td><td>:</td><td>{{form.tanggal_meninggal}}</td></tr>
    <tr><td>Tempat Meninggal</td><td>:</td><td>{{form.tempat_meninggal}}</td></tr>
    <tr><td>Penyebab Kematian</td><td>:</td><td>{{form.penyebab_meninggal}}</td></tr>
</table>
<p>Surat keterangan kematian ini dibuat atas dasar keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat keterangan kematian ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya oleh pihak keluarga yang berkepentingan.</p>',
                'requirements' => [
                    'KTP Pelapor',
                    'KTP & KK Almarhum',
                    'Surat Keterangan RS/RT',
                ],
                'form_fields' => [
                    [
                        'name' => 'nama_almarhum',
                        'key' => 'nama_almarhum',
                        'label' => 'Nama Almarhum / Almarhumah',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'tanggal_meninggal',
                        'key' => 'tanggal_meninggal',
                        'label' => 'Tanggal Meninggal',
                        'type' => 'date',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'tempat_meninggal',
                        'key' => 'tempat_meninggal',
                        'label' => 'Tempat Meninggal',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'penyebab_meninggal',
                        'key' => 'penyebab_meninggal',
                        'label' => 'Penyebab Meninggal',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SKL',
                'name' => 'Surat Keterangan Kelahiran',
                'description' => 'Surat keterangan kelahiran anak untuk pengurusan Akta Kelahiran resmi serta pembaruan Kartu Keluarga.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, menerangkan bahwa dari orang tua:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Orang Tua / Pemohon</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Alamat Domisili</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Telah lahir seorang anak dengan rincian data sebagai berikut:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Bayi / Anak</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{form.nama_bayi}}</strong></td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{form.jenis_kelamin}}</td></tr>
    <tr><td>Tempat Lahir</td><td>:</td><td>{{form.tempat_lahir}}</td></tr>
    <tr><td>Waktu / Tanggal Lahir</td><td>:</td><td>{{form.waktu_lahir}}</td></tr>
</table>
<p>Surat keterangan kelahiran ini diberikan guna keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KTP Kedua Orang Tua',
                    'Kartu Keluarga (KK)',
                    'Buku Nikah',
                    'Ket. Bidan/RS',
                ],
                'form_fields' => [
                    [
                        'name' => 'nama_bayi',
                        'key' => 'nama_bayi',
                        'label' => 'Nama Bayi',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'jenis_kelamin',
                        'key' => 'jenis_kelamin',
                        'label' => 'Jenis Kelamin',
                        'type' => 'select',
                        'required' => true,
                        'options' => ['Laki-laki', 'Perempuan'],
                    ],
                    [
                        'name' => 'waktu_lahir',
                        'key' => 'waktu_lahir',
                        'label' => 'Tanggal & Jam Lahir',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'tempat_lahir',
                        'key' => 'tempat_lahir',
                        'label' => 'Tempat Lahir',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SKP',
                'name' => 'Surat Keterangan Pindah',
                'description' => 'Surat keterangan pengantar kepindahan tempat tinggal penduduk dari wilayah Desa Gelam Jaya ke daerah tujuan baru.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, dengan ini menerangkan bahwa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{tempat_tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{jenis_kelamin}}</td></tr>
    <tr><td>Alamat Asal</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Berdasarkan permohonan yang bersangkutan, nama tersebut di atas mengajukan permohonan pindah domisili dengan rincian:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Alamat Tujuan Pindah</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{form.alamat_tujuan}}</strong></td></tr>
    <tr><td>Alasan Kepindahan</td><td>:</td><td>{{form.alasan_pindah}}</td></tr>
    <tr><td>Jumlah Pengikut</td><td>:</td><td>{{form.jumlah_pengikut}} orang</td></tr>
</table>
<p>Surat keterangan pengantar pindah ini diberikan untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KTP Pemohon',
                    'Kartu Keluarga (KK) Asli',
                    'Surat Pengantar RT/RW',
                ],
                'form_fields' => [
                    [
                        'name' => 'alamat_tujuan',
                        'key' => 'alamat_tujuan',
                        'label' => 'Alamat Tujuan Pindah',
                        'type' => 'textarea',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'alasan_pindah',
                        'key' => 'alasan_pindah',
                        'label' => 'Alasan Pindah',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'jumlah_pengikut',
                        'key' => 'jumlah_pengikut',
                        'label' => 'Jumlah Pengikut',
                        'type' => 'number',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SPKTP',
                'name' => 'Surat Pengantar KTP / Kartu Keluarga',
                'description' => 'Surat pengantar permohonan pembuatan KTP baru, pembaharuan KK, maupun penggantian dokumen yang rusak atau hilang.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, dengan ini menerangkan bahwa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{tempat_tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{jenis_kelamin}}</td></tr>
    <tr><td>Agama</td><td>:</td><td>{{agama}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{pekerjaan}}</td></tr>
    <tr><td>Alamat Domisili</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Orang tersebut di atas adalah benar warga Desa {{nama_desa}} yang mengajukan permohonan pengantar administrasi kependudukan berupa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Jenis Permohonan</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{form.jenis_permohonan}}</strong></td></tr>
    <tr><td>Keperluan</td><td>:</td><td>{{keperluan}}</td></tr>
</table>
<p>Surat pengantar ini dibuat untuk dapat diproses lebih lanjut di Kantor Kecamatan {{kecamatan}} atau Dinas Kependudukan dan Pencatatan Sipil {{kabupaten}}.</p>
<p>Demikian surat pengantar ini kami buat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KK Lama / Akta Lahir',
                    'Surat Pengantar RT/RW',
                ],
                'form_fields' => [
                    [
                        'name' => 'jenis_permohonan',
                        'key' => 'jenis_permohonan',
                        'label' => 'Jenis Permohonan',
                        'type' => 'select',
                        'required' => true,
                        'options' => [
                            'Penerbitan Baru',
                            'Perubahan Data Elemen',
                            'Penggantian Hilang / Rusak',
                        ],
                    ],
                    [
                        'name' => 'keperluan',
                        'key' => 'keperluan',
                        'label' => 'Keperluan',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
            [
                'code' => 'SKH',
                'name' => 'Surat Keterangan Kehilangan',
                'description' => 'Surat pengantar keterangan kehilangan barang atau dokumen untuk dasar penerbitan laporan kepolisian setempat.',
                'template' => '<p>Yang bertanda tangan di bawah ini Pemerintah Desa {{nama_desa}}, Kecamatan {{kecamatan}}, {{kabupaten}}, dengan ini menerangkan bahwa:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Nama Lengkap</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{nama}}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{nik}}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{tempat_tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{jenis_kelamin}}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{pekerjaan}}</td></tr>
    <tr><td>Alamat Domisili</td><td>:</td><td>{{alamat}}</td></tr>
</table>
<p>Telah melapor kepada kami bahwa yang bersangkutan telah kehilangan dokumen / barang dengan rincian sebagai berikut:</p>
<table class="table-bio">
    <tr><td style="width: 185px; vertical-align: top;">Barang / Dokumen Hilang</td><td style="width: 15px; vertical-align: top;">:</td><td><strong>{{form.barang_hilang}}</strong></td></tr>
    <tr><td>Waktu & Lokasi Kejadian</td><td>:</td><td>{{form.waktu_dan_lokasi}}</td></tr>
</table>
<p>Surat keterangan ini diberikan sebagai pengantar pelaporan surat tanda kehilangan ke Kepolisian setempat untuk keperluan: <strong>{{keperluan}}</strong>.</p>
<p>Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>',
                'requirements' => [
                    'KTP Pemohon',
                    'Kartu Keluarga (KK)',
                    'Surat Pengantar RT/RW',
                ],
                'form_fields' => [
                    [
                        'name' => 'barang_hilang',
                        'key' => 'barang_hilang',
                        'label' => 'Barang / Dokumen yang Hilang',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                    [
                        'name' => 'waktu_dan_lokasi',
                        'key' => 'waktu_dan_lokasi',
                        'label' => 'Perkiraan Tanggal & Lokasi Kejadian',
                        'type' => 'text',
                        'required' => true,
                        'options' => [],
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($types) {
            foreach ($types as $typeData) {
                $requirements = $typeData['requirements'];

                $letterType = LetterType::updateOrCreate(
                    ['code' => $typeData['code']],
                    [
                        'name' => $typeData['name'],
                        'description' => $typeData['description'],
                        'requirements' => $requirements,
                        'form_fields' => $typeData['form_fields'],
                        'template' => $typeData['template'],
                        'is_active' => true,
                    ]
                );

                // Sync letter_type_requirements table
                $letterType->typeRequirements()->delete();
                foreach ($requirements as $req) {
                    LetterTypeRequirement::create([
                        'letter_type_id' => $letterType->id,
                        'name' => $req,
                        'is_required' => true,
                    ]);
                }
            }
        });
    }
}
