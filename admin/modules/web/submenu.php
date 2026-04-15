<?php
/**
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com)
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 */

/* Serial control module submenu items */

// IP based access limitation
do_checkIP('smc');
do_checkIP('smc-serialcontrol');

$menu[] = array('Header', __('Web'));
$menu[] = array(__('About Us'), MWB.'web/index.php', __('About Us'));
$menu[] = array(__('Ebook'), MWB.'web/ebook.php', __('Ebook'));
$menu[] = array(__('Local Repository'), MWB.'web/local_repo.php', __('Local Repository'));
$menu[] = array(__('Agenda'), MWB.'web/agenda.php', __('Agenda'));
$menu[] = array(__('Artikel'), MWB.'web/artikel.php', __('Artikel'));
$menu[] = array(__('Banner'), MWB.'web/banner2.php', __('Banner'));
$menu[] = array(__('Berita'), MWB.'web/news.php', __('Berita'));
$menu[] = array(__('Kotak Saran'), MWB.'web/kotak_saran.php', __('Kotak Saran'));
$menu[] = array(__('Polling'), MWB.'web/polling.php', __('Polling'));
$menu[] = array(__('Statis & Link'), MWB.'web/link.php', __('Statis & Link'));
$menu[] = array(__('Usulan Buku'), MWB.'web/usulan_buku.php', __('Usulan Buku'));
$menu[] = array('Header', __('Galeri'));
$menu[] = array(__('Video'), MWB.'web/video.php', __('Video'));
$menu[] = array(__('Galeri Gambar'), MWB.'web/gallery.php', __('Galeri Gambar'));
$menu[] = array('Header', __('Other'));
$menu[] = array(__('Social Media'), MWB.'web/socmed.php', __('Social Media'));
$menu[] = array(__('Template Surat'), MWB.'web/mailtpl.php', __('Template Surat'));
$menu[] = array(__('Page'), MWB.'web/page.php', __('Page Setting'));
$menu[] = array('Header', __('Layanan'));
$menu[] = array(__('Profil Perpustakaan'), MWB.'web/profil_perpus.php', __('Profil Perpustakaan'));
$menu[] = array(__('Persyaratan Layanan'), MWB.'web/persyaratan_layanan.php', __('Persyaratan Layanan'));
$menu[] = array(__('Prosedur Layanan'), MWB.'web/prosedur_layanan.php', __('Prosedur Layanan'));
$menu[] = array(__('Produk Layanan'), MWB.'web/produk_layanan.php', __('Produk Layanan'));
$menu[] = array(__('Waktu Layanan'), MWB.'web/waktu_layanan.php', __('Waktu Layanan'));
$menu[] = array(__('Biaya Layanan'), MWB.'web/biaya_layanan.php', __('Biaya Layanan'));
$menu[] = array(__('Pengelolaan Pengaduan'), MWB.'web/pengaduan_layanan.php', __('Pengelolaan Pengaduan'));
$menu[] = array(__('Maklumat Layanan'), MWB.'web/maklumat_layanan.php', __('Maklumat Layanan'));
$menu[] = array(__('Survei Kepuasan Pengguna'), MWB.'web/survei_kepuasan.php', __('Survei Kepuasan Pengguna'));
