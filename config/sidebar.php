<?php
return [
   [
      'type' => 'link',
      'label' => 'Dashboard',
      'icon' => 'fas fa-home',
      'route' => 'dashboard',
      'permission' => 'dashboard',
   ],
   [
      'type' => 'group',
      'label' => 'Manajemen User',
      'icon' => 'fas fa-user',
      'children' => [
         [
            'label' => 'Data User',
            'route' => 'user.index',
            'permission' => 'user',
         ],
         [
            'label' => 'Hak Akses',
            'route' => 'hak-akses.index',
            'permission' => 'hak-akses',
         ],
      ],
   ],

   [
      'type' => 'group',
      'label' => 'Master Data',
      'icon' => 'fas fa-database',
      'children' => [
         [
            'label' => 'Program Studi',
            'route' => 'programstudi.index',
            'permission' => 'programstudi',
         ],
         [
            'label' => 'Data Divisi',
            'route' => 'divisi.index',
            'permission' => 'divisi',
         ],
         [
            'label' => 'Data Jabatan',
            'route' => 'jabatan.index',
            'permission' => 'jabatan',
         ],
      ],
   ],

   [
      'type' => 'group',
      'label' => 'Keorganisasian',
      'icon' => 'fas fa-list',
      'children' => [
         [
            'label' => 'Data Pengurus',
            'route' => 'pengurus.index',
            'permission' => 'pengurus',
         ],
         [
            'label' => 'Program Kerja',
            'route' => 'program-kerja.index',
            'permission' => 'program-kerja',
         ],
      ],
   ],

   [
      'type' => 'group',
      'label' => 'Konten Website',
      'icon' => 'fas fa-globe',
      'children' => [
         [
            'label' => 'Header',
            'route' => 'header.index',
            'permission' => 'header',
         ],
         [
            'label' => 'Kategori Berita',
            'route' => 'berita.index',
            'permission' => 'berita',
         ],
         [
            'label' => 'Tentang Kami',
            'route' => 'profil-organisasi.index',
            'permission' => 'profil-organisasi',
         ],
         [
            'label' => 'Galeri',
            'route' => 'galeri.index',
            'permission' => 'galeri',
         ],

      ],
   ],
   [
'type'       => 'link',
'label'      => 'agenda',
'icon'       => 'fas fa-file-user',
'route'      => 'agenda.index',
'permission' => 'agenda',
   ],
   [
'type'       => 'link',
'label'      => 'Laporan',
'icon'       => 'fas fa-file-alt',
'route'      => 'laporan.index',
'permission' => 'laporan',
   ],

];
