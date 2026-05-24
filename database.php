<?php
// database.php
// Sumber data musik terpusat yang dikelola di sisi server PHP

$music_database = [
    [
        "id" => "track_1",
        "title" => "Senandung Senja",
        "artist" => "Swara Nusantara",
        "genre" => "Folk",
        "cover" => "https://placehold.co/400x400/0891b2/ffffff?text=Senandung+Senja",
        "audioSrc" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3",
        "duration" => "6:12",
        "lyrics" => [
            ["time" => 0, "text" => "[Musik Akustik Pembuka]"],
            ["time" => 10, "text" => "Senja tiba menyapa buana..."],
            ["time" => 20, "text" => "Membawa kedamaian yang mendalam di jiwa..."],
            ["time" => 30, "text" => "Mari bernyanyi mengikuti hembusan angin malam..."],
            ["time" => 42, "text" => "Harmoni alam mengiringi setiap petualangan kita..."],
            ["time" => 55, "text" => "[Interlude Gitar Akustik Indah]"]
        ]
    ],
    [
        "id" => "track_2",
        "title" => "Gema Nusantara",
        "artist" => "Lana Dewantara",
        "genre" => "Ambient",
        "cover" => "https://placehold.co/400x400/4f46e5/ffffff?text=Gema+Nusantara",
        "audioSrc" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3",
        "duration" => "7:05",
        "lyrics" => [
            ["time" => 0, "text" => "[Efek Alam & Angin Berhembus]"],
            ["time" => 12, "text" => "Gemuruh ombak dan gema nyanyian alam liar..."],
            ["time" => 28, "text" => "Kita menyatu di dalam frekuensi kesadaran tinggi..."],
            ["time" => 44, "text" => "Malam membawa ketenangan abadi bagi pejuang mimpi..."]
        ]
    ],
    [
        "id" => "track_3",
        "title" => "Rintik Hujan",
        "artist" => "Syahdu Lofi",
        "genre" => "Lofi",
        "cover" => "https://placehold.co/400x400/db2777/ffffff?text=Rintik+Hujan",
        "audioSrc" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3",
        "duration" => "5:44",
        "lyrics" => [
            ["time" => 0, "text" => "[Suara Hujan Lofi Rileks]"],
            ["time" => 15, "text" => "Secangkir kopi hangat menemani sepi..."],
            ["time" => 30, "text" => "Biarkan detak jam berlalu tanpa beban emosi..."],
            ["time" => 45, "text" => "Musik meredam kecemasan di kepala..."]
        ]
    ],
    [
        "id" => "track_4",
        "title" => "Langkah Baru",
        "artist" => "Project Neon",
        "genre" => "Pop",
        "cover" => "https://placehold.co/400x400/059669/ffffff?text=Langkah+Baru",
        "audioSrc" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3",
        "duration" => "5:02",
        "lyrics" => [
            ["time" => 0, "text" => "[Ketukan Drum Elektronik Pop Upbeat]"],
            ["time" => 8, "text" => "Saat mentari bersinar lebih silau..."],
            ["time" => 18, "text" => "Langkah kaki tak lagi ragu atau galau..."]
        ]
    ]
];
?>