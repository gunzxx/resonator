<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoreController extends Controller
{
    /**
     * Menampilkan halaman Lore.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $loreContent = [
            'title' => 'Lore Wuthering Waves',
            'description' => 'Selami cerita di balik dunia Wuthering Waves, mulai dari peristiwa Lament hingga misteri di balik Tacet Discord.',
            'sections' => [
                [
                    'heading' => 'The Lament',
                    'text' => 'Ratapan, ia meruntuhkan kota, merobohkan menara, meremukkan peradaban. Tak ada yang lolos darinya.',
                    'image' => 'images/9.png', // Ganti dengan path foto Anda
                    'url' => 'https://wutheringwaves.fandom.com/wiki/The_Lament',
                ],
                [
                    'heading' => 'Waveworn Phenomenon',
                    'text' => 'Anomali yang terjadi setelah Ratapan, termasuk pembentukan Medan Tacet, Laut Eterik, dan lain lain.',
                    'image' => 'images/10.png', // Ganti dengan path foto Anda
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Waveworn_Phenomenon',
                ],
                [
                    'heading' => 'Threnodian',
                    'text' => 'Makhluk tangguh yang lahir dari Laments, menghancurkan jiwa dan memakan kemauan manusia ',
                    'image' => 'images/14.png', // Ganti dengan path foto Anda
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Threnodian',
                ],
                [
                    'heading' => 'Tacet Discord',
                    'text' => 'Makhluk-makhluk menakutkan yang muncul setelah peristiwa Lament. Dapat memangsa siapa saja',
                    'image' => 'images/11.png', // Ganti dengan path foto Anda
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Tacet_Discord',
                ],
                [
                    'heading' => 'Sentinels',
                    'text' => 'Berdiri di ambang peradaban dan sejarah, sebagai penjaga dan pemandu umat manusia.',
                    'image' => 'images/13.png', // Ganti dengan path foto Anda
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Sentinel',
                ],
            ]
        ];

        return view('lore.index', compact('loreContent'));
    }
}