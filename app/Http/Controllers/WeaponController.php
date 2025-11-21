<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WeaponController extends Controller
{
    /**
     * Menampilkan halaman Weapons.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $weaponContent = [
            'title' => 'Senjata di Wuthering Waves',
            'description' => 'Berbagai jenis senjata yang digunakan oleh Resonator. Setiap senjata memiliki kekuatan dan kemampuan unik yang dapat mengubah jalannya pertempuran.',
            'sections' => [
                [
                    'heading' => 'Sword',
                    'text' => 'Pedang adalah salah satu dari lima jenis senjata. Berfokus pada kecepatan dan keelokan.',
                    'image' => 'images/8.png',
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Sword',
                ],
                [
                    'heading' => 'Broadblade',
                    'text' => 'Broadblade adalah senjata berat yang berfokus pada kerusakan besar di setiap ayunannya.',
                    'image' => 'images/1.png',
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Broadblade',
                ],
                [
                    'heading' => 'Pistols',
                    'text' => 'Pistols adalah senjata jarak jauh dan dapat menyerang musuh dari kejauhan dengan presisi tinggi.',
                    'image' => 'images/3.png',
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Pistols',
                ],
                [
                    'heading' => 'Gauntlets',
                    'text' => 'Gauntlets adalah sarung tangan yang meningkatkan kekuatan serangan tangan kosong.',
                    'image' => 'images/2.png',
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Gauntlets',
                ],
                [
                    'heading' => 'Rectifier',
                    'text' => 'Rectifier adalah senjata yang digunakan untuk menyalurkan energi dan serangan elemen atribut',
                    'image' => 'images/4.png',
                    'url' => 'https://wutheringwaves.fandom.com/wiki/Rectifier',
                ],
            ]
        ];

        return view('weapons.index', compact('weaponContent'));
    }
}