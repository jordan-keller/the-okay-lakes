<?php

use Illuminate\Support\Str;

return [
    'baseUrl' => 'http://theokaylakes.test',
    'production' => false,
    'siteName' => 'The Okay Lakes',
    'siteDescription' => 'Redshift is an album for night drives on Michigan back roads.',
    'siteAuthor' => 'The Okay Lakes',
    'pretty_urls' => true,
    'parseMarkdownWithBlade' => true,

    'vite' => [
        'build_path' => 'assets/build',
    ],

    'nav' => [
        ['href' => '/redshift',  'label' => 'Redshift'],
        ['href' => '/about',  'label' => 'About'],
        ['href' => '/lyrics', 'label' => 'Lyrics'],
        ['href' => '/videos', 'label' => 'Videos'],
        ['href' => '/liner-notes', 'label' => 'Liner Notes'],
        ['href' => '/listen', 'label' => 'Listen'],
    ],

    // ─────────────────────────────────────────────
    // GLOBAL SONG DATA
    // Access anywhere via $page->songs['slug'].
    // ─────────────────────────────────────────────
    'songs' => [
        'a-cross-on-a-gravel-road' => [
            'title'    => 'A Cross on a Gravel Road',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/a-cross-on-a-gravel-road.jpg',
            'track'    => 1,
            'duration' => '05:32',
            'category' => null,
        ],
        'sleeveless-hearts' => [
            'title'    => 'Sleeveless Hearts',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/sleeveless-hearts.jpg',
            'track'    => 2,
            'duration' => '04:25',
            'category' => null,
        ],
        'cracks' => [
            'title'    => 'Cracks',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/cracks.jpg',
            'track'    => 3,
            'duration' => '03:46',
            'category' => null,
        ],
        'a-trusty-lie' => [
            'title'    => 'A Trusty Lie',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/a-trusty-lie.jpg',
            'track'    => 4,
            'duration' => '04:49',
            'category' => null,
        ],
        'the-life-ill-leave-you' => [
            'title'    => "The Life I'll Leave You",
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/the-life-ill-leave-you.jpg',
            'track'    => 5,
            'duration' => '05:01',
            'category' => null,
        ],
        'days-burn-down' => [
            'title'    => 'Days Burn Down',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/days-burn-down.jpg',
            'track'    => 6,
            'duration' => '04:51',
            'category' => null,
        ],
        'redshift' => [
            'title'    => 'Redshift',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/redshift.jpg',
            'track'    => 7,
            'duration' => '04:47',
            'category' => null,
        ],
        'hallelujah-clouds' => [
            'title'    => 'Hallelujah Clouds',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/hallelujah-clouds.jpg',
            'track'    => 8,
            'duration' => '04:54',
            'category'  => null,
            'featuring' => 'Makena Hartlin',
        ],
        'old-bruise' => [
            'title'    => 'Old Bruise',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/old-bruise.jpg',
            'track'    => 9,
            'duration' => '04:44',
            'category' => null,
        ],
        'till-the-endtime-begins' => [
            'title'    => 'Till the End Time Begins',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/till-the-end-time-begins.jpg',
            'track'    => 10,
            'duration' => '05:50',
            'category' => null,
        ],
        'the-graves-of-the-glaciers' => [
            'title'    => '(The Graves of the Glaciers)',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/the-graves-of-the-glaciers.jpg',
            'track'    => 11,
            'duration' => '01:27',
            'category' => null,
        ],
        'a-handful-of-mud' => [
            'title'    => 'A Handful of Mud',
            'album'    => 'Redshift',
            'image'    => '/assets/img/song-arts/a-handful-of-mud.jpg',
            'track'    => 12,
            'duration' => '04:07',
            'category' => null,
        ],
    ],

    'slides' => require 'source/_data/slides.php',
    'landing' => require 'source/_data/landing.php',
    'notes' => require __DIR__ . '/source/_data/notes.php',

    'collections' => [
        'posts' => [
            'author' => 'Author Name',
            'sort'   => '-date',
            'path'   => 'blog/{filename}',
        ],

        'categories' => [
            'path'  => '/blog/categories/{filename}',
            'posts' => function ($page, $allPosts) {
                return $allPosts->filter(function ($post) use ($page) {
                    return $post->categories
                        ? in_array($page->getFilename(), $post->categories, true)
                        : false;
                });
            },
        ],

        'videos' => [
            'path' => '_videos',
            'sort' => '-date',
        ],

        'lyrics' => [
            'path' => 'lyrics/{filename}',
            'sort' => 'track',
        ],
        'liner_notes' => [
            'path' => 'liner-notes/{filename}',
            'sort' => 'track',
],
    ],

    // helpers
    'getDate' => function ($page) {
        return Datetime::createFromFormat('U', $page->date);
    },
    'getExcerpt' => function ($page, $length = 255) {
        if ($page->excerpt) {
            return $page->excerpt;
        }

        $content = preg_split('/<!-- more -->/m', $page->getContent(), 2);
        $cleaned = trim(
            strip_tags(
                preg_replace(['/<pre>[\w\W]*?<\/pre>/', '/<h\d>[\w\W]*?<\/h\d>/'], '', $content[0]),
                '<code>'
            )
        );

        if (count($content) > 1) {
            return $cleaned;
        }

        $truncated = substr($cleaned, 0, $length);

        if (substr_count($truncated, '<code>') > substr_count($truncated, '</code>')) {
            $truncated .= '</code>';
        }

        return strlen($cleaned) > $length
            ? preg_replace('/\s+?(\S+)?$/', '', $truncated) . '...'
            : $cleaned;
    },
    'isActive' => function ($page, $path) {
        return Str::endsWith(trimPath($page->getPath()), trimPath($path));
    },
];