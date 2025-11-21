<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorldController extends Controller
{
    /**
     * Menampilkan halaman World.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $worldContent = [
            'title' => 'Dunia Solaris',
            'description' => 'Dunia di Wuthering Waves dikenal sebagai Soli, sebuah daratan yang hancur oleh peristiwa bencana yang dikenal sebagai Lament. Peristiwa tersebut memunculkan makhluk dan fenomena aneh, meninggalkan dunia dalam keadaan kacau balau.',
            'sections' => [
                [
                    'heading' => 'Rinascita',
                    'text' => 'Imperator yang dikenal sebagai Sentinel membimbing warga Rinascita pergi ke tanah suci.',
                    'image' => 'images/7.png', // <-- Ganti dengan nama file gambar Anda
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Rinascita',
                ],
                [
                    'heading' => 'Huanglong',
                    'text' => 'Dia binatang buas, mirip singa. Ia memancarkan kekuatan dan kecerdasan, mencakup tindakan manusia',
                    'image' => 'images/6.png', // <-- Ganti dengan nama file gambar Anda
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Huanglong',
                ],
                [
                    'heading' => 'New Federation',
                    'text' => 'Terkenal akan fokus ekstrimnya pada teknologi dan isu sosial yang fanatik dan pengabaian  etika.',
                    'image' => 'images/0.png', // <-- Ganti dengan nama file gambar Anda
                    'url' => 'https://wutheringwaves.fandom.com/wiki/New_Federation',
                ],
            ]
        ];
        
        return view('world.index', compact('worldContent'));
    }
}