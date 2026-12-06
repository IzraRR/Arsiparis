<?php

namespace Database\Seeders;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AttachDummyFilesSeeder extends Seeder
{
    /**
     * Generate file PDF dummy untuk semua data surat_masuk, surat_keluar,
     * arsip, dan disposisi yang belum memiliki file.
     */
    public function run(): void
    {
        Storage::disk('local')->makeDirectory('private/surat_masuk');
        Storage::disk('local')->makeDirectory('private/surat_keluar');
        Storage::disk('local')->makeDirectory('private/arsip');
        File::ensureDirectoryExists(public_path('uploads/disposisi'));

        // 1. Surat Masuk
        $suratMasukList = DB::table('surat_masuk')
            ->where(function ($q) {
                $q->whereNull('file_surat')->orWhere('file_surat', '');
            })
            ->get();

        foreach ($suratMasukList as $sm) {
            $filename = 'sm_' . $sm->id . '_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $sm->nomor_agenda) . '.pdf';
            $html = $this->buildHtml(
                'SURAT MASUK',
                $sm->nomor_surat,
                [
                    'Nomor Agenda' => $sm->nomor_agenda,
                    'Tanggal Surat' => $sm->tanggal_surat,
                    'Tanggal Terima' => $sm->tanggal_terima,
                    'Pengirim' => $sm->pengirim,
                    'Perihal' => $sm->perihal,
                    'Prioritas / Sifat' => strtoupper($sm->prioritas) . ' / ' . strtoupper($sm->sifat),
                ],
                $sm->keterangan ?? 'Dokumen surat masuk untuk keperluan pengujian sistem Arsiparis.'
            );

            Storage::disk('local')->put('private/surat_masuk/' . $filename, Pdf::loadHTML($html)->output());
            DB::table('surat_masuk')->where('id', $sm->id)->update(['file_surat' => $filename]);
        }

        // 2. Surat Keluar
        $suratKeluarList = DB::table('surat_keluar')
            ->where(function ($q) {
                $q->whereNull('file_surat')->orWhere('file_surat', '');
            })
            ->get();

        foreach ($suratKeluarList as $sk) {
            $filename = 'sk_' . $sk->id . '_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $sk->nomor_surat) . '.pdf';
            $html = $this->buildHtml(
                'SURAT KELUAR',
                $sk->nomor_surat,
                [
                    'Tanggal Surat' => $sk->tanggal_surat,
                    'Tujuan' => $sk->tujuan,
                    'Perihal' => $sk->perihal,
                    'Penandatangan' => $sk->penandatangan,
                    'Status' => strtoupper($sk->status) . ' (' . strtoupper($sk->status_verifikasi ?? 'draft') . ')',
                    'Prioritas / Sifat' => strtoupper($sk->prioritas) . ' / ' . strtoupper($sk->sifat),
                ],
                $sk->keterangan ?? 'Dokumen surat keluar resmi instansi untuk keperluan pengujian sistem Arsiparis.'
            );

            Storage::disk('local')->put('private/surat_keluar/' . $filename, Pdf::loadHTML($html)->output());
            DB::table('surat_keluar')->where('id', $sk->id)->update(['file_surat' => $filename]);
        }

        // 3. Arsip
        $arsipList = DB::table('arsip')
            ->where(function ($q) {
                $q->whereNull('file_dokumen')->orWhere('file_dokumen', '');
            })
            ->get();

        foreach ($arsipList as $arsip) {
            $filename = 'arsip_' . $arsip->id . '_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $arsip->nomor_dokumen) . '.pdf';
            $html = $this->buildHtml(
                'DOKUMEN ARSIP DIGITAL',
                $arsip->nomor_dokumen,
                [
                    'Judul Dokumen' => $arsip->judul,
                    'Tanggal Dokumen' => $arsip->tanggal_dokumen,
                    'Status Arsip' => strtoupper($arsip->status_arsip ?? 'aktif'),
                    'Klasifikasi Keamanan' => strtoupper($arsip->klasifikasi_keamanan ?? 'biasa'),
                    'Tags' => $arsip->tags ?? '-',
                ],
                $arsip->keterangan ?? 'Berkas arsip digital instansi untuk keperluan pengujian sistem Arsiparis.'
            );

            Storage::disk('local')->put('private/arsip/' . $filename, Pdf::loadHTML($html)->output());
            DB::table('arsip')->where('id', $arsip->id)->update(['file_dokumen' => $filename]);
        }

        // 4. Disposisi
        $disposisiList = DB::table('disposisi')
            ->where(function ($q) {
                $q->whereNull('file_lampiran')->orWhere('file_lampiran', '');
            })
            ->get();

        foreach ($disposisiList as $disp) {
            $filename = 'disp_' . $disp->id . '_lampiran.pdf';
            $html = $this->buildHtml(
                'LEMBAR LAMPIRAN DISPOSISI',
                'DISP-' . str_pad((string) $disp->id, 4, '0', STR_PAD_LEFT),
                [
                    'ID Surat Masuk' => (string) $disp->surat_masuk_id,
                    'Tanggal Disposisi' => $disp->tanggal_disposisi,
                    'Batas Waktu' => $disp->batas_waktu ?? '-',
                    'Status' => strtoupper($disp->status),
                    'Instruksi' => $disp->instruksi,
                ],
                $disp->catatan ?? 'Lampiran lembar disposisi untuk keperluan pengujian sistem Arsiparis.'
            );

            file_put_contents(public_path('uploads/disposisi/' . $filename), Pdf::loadHTML($html)->output());
            DB::table('disposisi')->where('id', $disp->id)->update(['file_lampiran' => $filename]);
        }
    }

    private function buildHtml(string $jenis, string $nomor, array $meta, string $isi): string
    {
        $rows = '';
        foreach ($meta as $label => $value) {
            $rows .= '<tr><td style="width:170px;font-weight:bold;padding:4px 0;vertical-align:top;">'
                . htmlspecialchars($label)
                . '</td><td style="width:15px;padding:4px 0;vertical-align:top;">:</td><td style="padding:4px 0;">'
                . htmlspecialchars((string) $value)
                . '</td></tr>';
        }

        return '<!DOCTYPE html><html><head><meta charset="utf-8"><style>'
            . 'body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#1f2937;margin:30px;}'
            . '.kop{text-align:center;border-bottom:3px double #111827;padding-bottom:10px;margin-bottom:20px;}'
            . '.kop h2{margin:0;font-size:16px;letter-spacing:1px;}'
            . '.kop p{margin:3px 0 0;font-size:11px;color:#4b5563;}'
            . '.badge{display:inline-block;background:#e5e7eb;padding:4px 10px;font-weight:bold;font-size:11px;margin-bottom:14px;}'
            . '.content{margin-top:20px;line-height:1.6;text-align:justify;}'
            . '.footer{margin-top:40px;font-size:10px;color:#6b7280;border-top:1px solid #d1d5db;padding-top:8px;}'
            . '</style></head><body>'
            . '<div class="kop"><h2>SISTEM INFORMASI ARSIPARIS</h2><p>Dokumen Dummy Resmi untuk Pengujian Aplikasi</p></div>'
            . '<div class="badge">' . htmlspecialchars($jenis) . ' &mdash; ' . htmlspecialchars($nomor) . '</div>'
            . '<table style="width:100%;border-collapse:collapse;">' . $rows . '</table>'
            . '<div class="content"><p><strong>Keterangan / Isi Ringkas:</strong></p><p>' . htmlspecialchars($isi) . '</p></div>'
            . '<div class="footer">Digenerate otomatis oleh AttachDummyFilesSeeder &bull; ' . date('Y-m-d H:i:s') . '</div>'
            . '</body></html>';
    }
}
