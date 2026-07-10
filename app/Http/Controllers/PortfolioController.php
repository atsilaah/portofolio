<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    /**
     * Semua data proyek. Taruh di satu tempat supaya gampang ditambah/diedit.
     * "screenshot" = gambar besar tampilan aplikasi (opsional, ditampilkan terpisah dari dokumen).
     * "documents" = dokumen pendukung (WBS, Gantt, dll), ditampilkan sebagai galeri kecil.
     */
    private function projects(): array
    {
        return [
            'simakopi' => [
                'title' => 'SIMAKOPI',
                'subtitle' => 'Sistem Informasi Manajemen Operasional Kopi',
                'role' => 'Project Manager & Tester',
                'course' => 'Pengembangan Perangkat Lunak',
                'desc' => 'Bertanggung jawab dalam perencanaan proyek hingga tahap pengujian sistem. Pada tahap perencanaan, menyusun Project Charter, WBS, dan Gantt Chart sebagai acuan pelaksanaan proyek. Pada tahap analisis dan desain, membuat DFD, backlog, scenario diagram, activity diagram, dan sequence diagram. Di tahap akhir, menyusun Software Test Plan (STP), melaksanakan pengujian sistem, dan menyusun Software Test Report (STR).',
                'screenshot' => 'simakopi-screenshot-home.jpeg',
                'documents' => [
                    ['label' => 'WBS', 'image' => 'simakopi-wbs.png'],
                    ['label' => 'Gantt Chart', 'image' => 'simakopi-ganttchart.png'],
                    ['label' => 'DFD', 'image' => 'simakopi-dfd.png'],
                    ['label' => 'Project Charter', 'image' => 'simakopi-charter.png'],
                    ['label' => 'Backlog', 'image' => 'simakopi-backlog.png'],
                    ['label' => 'Scenario Diagram', 'image' => 'simakopi-scenario.png'],
                    ['label' => 'Activity Diagram', 'image' => 'simakopi-activitydiagram.png'],
                    ['label' => 'Sequence Diagram', 'image' => 'simakopi-sequence.png'],
                    ['label' => 'Software Test Plan (STP)', 'image' => 'simakopi-stp.png'],
                    ['label' => 'Software Test Report (STR)', 'image' => 'simakopi-str.png'],
                ],
            ],
            'mua-by-lala' => [
                'title' => 'MUA by Lala',
                'subtitle' => 'Sistem Informasi Booking Makeup Artist',
                'role' => 'Developer',
                'course' => 'Pemrograman Web',
                'desc' => 'Sistem informasi booking makeup artist berbasis Laravel dengan tiga peran pengguna (admin, MUA, customer), lengkap dengan notifikasi dan penjadwalan.',
                'screenshot' => 'mua-screenshot-home.png',
                'documents' => [],
            ],
            'laporan-ml' => [
                'title' => 'SIGMA',
                'subtitle' => 'Sistem Informasi Penjualan Ikan Koi Berbasis Web',
                'role' => null,
                'course' => 'Analisa Perancangan Sistem & Object Oriented Design',
                'desc' => 'Proyek ini merupakan analisis dan perancangan sistem informasi penjualan ikan koi berbasis web. Sistem dirancang untuk mendukung proses jual-beli ikan koi secara online, mencakup fitur seperti katalog produk, transaksi pemesanan, hingga pengelolaan data penjualan. .',
                'screenshot' => 'sigma-screenshot-home.png',
                'documents' => [],
            ],
        ];
    }

    public function index()
    {
        return view('portfolio', ['projects' => $this->projects()]);
    }
}
