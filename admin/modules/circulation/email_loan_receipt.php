<?php
/**
 * Copyright (C) 2010 Arie Nugraha (dicarve@yahoo.com)
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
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


/* Loan Circulation Receipt Pop Windows */

// key to authenticate
//if (!defined('INDEX_AUTH')) {
//    define('INDEX_AUTH', '1');
//}

// main system configuration
//require '../../../sysconfig.inc.php';
require SB.'admin/default/session_check.inc.php';
require_once MDLBS.'membership/member_base_lib.inc.php';
require LIB.'phpmailer/PHPMailerAutoload.php';

// get data
//$memberID = $dbs->escape_string(trim($_POST['memberID']));
// create member Instance
//$member = new member($dbs, $memberID);
// send e-mail
//$status = $member->sendOverdueNotice();
// get message
//echo $status['message'];

// page title
$page_title = 'Loan Receipt';

// start the output buffer
ob_start();
/* main content */
$subject = '';
?>
<style type="text/css">
@media all {
.page-break { display: none; }
}
@media print {
    * { background: transparent !important; color: black !important; text-shadow: none !important; filter:none !important;
    -ms-filter: none !important; } /* Black prints faster: sanbeiji.com/archives/953 */
    p a, p a:visited { color: #444 !important; text-decoration: underline; }
    p a[href]:after { content: " (" attr(href) ")"; }
    abbr[title]:after { content: " (" attr(title) ")"; }
    .ir a:after, a[href^="javascript:"]:after, a[href^="#"]:after { content: ""; }  /* Don't show links for images, or javascript/internal links */
    pre, blockquote { border: 1px solid #999; page-break-inside: avoid; }
    thead { display: table-header-group; } /* css-discuss.incutio.com/wiki/Printing_Tables */
    tr, img { page-break-inside: avoid; }
    @page { margin: 0.5cm; }
    p, h2, h3 { orphans: 3; widows: 3; }
    h2, h3{ page-break-after: avoid; }
    .hide-on-print { display: none !important; }
    .print-only { display: block !important; }
    .page-break { display: block; page-break-before: always; }
}
table {
	width: 100%;
}
hr {
	border: 1px dashed;
}
</style>
<?php ob_start(); ?>
        <!-- LOAN -->
        <?php if (isset($_SESSION['receipt_record']['loan']) || isset($_SESSION['receipt_record']['extend'])) { 
            $subject = 'BUKTI TRANSAKSI PEMINJAMAN BUKU';
        ?>
        <table>
            <tr><td colspan="2"><h2>BUKTI TRANSAKSI PEMINJAMAN BUKU</h2></td></tr>
            <tr><td colspan="2"><h2><?php echo $sysconf['library_name'] ?></h2></td></tr>
            <tr><td colspan="2"><hr/></td></tr>
            <tr>
                <td width="20%"><?php echo date('d/m/Y', strtotime($_SESSION['receipt_record']['date'])); ?></td>
                <td width="80%"><?php echo date('h:i A', strtotime($_SESSION['receipt_record']['date'])); ?></td>
            </tr>
            <tr><td colspan="2"><hr/></td></tr>
            <tr></tr>
        </table>
        <br/>
        <table>
            <tr>
                <td>ID Anggota</td>
                <td width="2%">:</td>
                <td width="80%"><?php echo $_SESSION['receipt_record']['memberID']; ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><?php echo $_SESSION['receipt_record']['memberName']; ?></td>
            </tr>
            <tr>
                <td>Unit kerja</td>
                <td>:</td>
                <td><?php echo $_SESSION['receipt_record']['instName']; ?></td>
            </tr>
        </table>	
        <br/>
        <br/>
        <table>
            <tr><td colspan="5"><b>Daftar Peminjaman Buku</b></td></tr>
            <tr>
                <td width="5%">No.</td>
                <td width="20%">ID Buku</td>
                <td width="45%">Judul</td>
                <td width="15%">Pinjam</td>
                <td width="15%">Batas</td>
            </tr>
            <tr><td colspan="5"><hr/></td></tr>
            <?php
            $i = 1;
            if (isset($_SESSION['receipt_record']['loan'])) {
                foreach ($_SESSION['receipt_record']['loan'] as $loan) { ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $loan['itemCode']; ?></td>
                    <td><?php echo $loan['title']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($loan['loanDate'])); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($loan['dueDate'])); ?></td>
                </tr>
            <?php
                    $i++;
                }
            }

            $i = 1;
            if (isset($_SESSION['receipt_record']['extend'])) {
                foreach ($_SESSION['receipt_record']['extend'] as $ext) { ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $ext['itemCode']; ?></td>
                    <td><?php echo $ext['title'] . ' ' . '<strong>(Perpanjangan)</strong>'; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($ext['loanDate'])); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($ext['dueDate'])); ?></td>
                </tr>
            <?php
                    $i++;
                }
            }
            ?>
            <tr><td colspan="5"><hr/></td></tr>
        </table>

        <?php 
        } 
        # to remove extended items from return session list
        if (isset($_SESSION['receipt_record']['return']) AND isset($_SESSION['receipt_record']['extend'])) {
            foreach ($_SESSION['receipt_record']['extend'] as $key => $value) {
                if ($_SESSION['receipt_record']['extend'][$key]['itemCode'] == $_SESSION['receipt_record']['return'][$key]['itemCode']) {
                    unset($_SESSION['receipt_record']['return'][$key]);
                }
            }
        }
        ?>

        <!-- RETURN -->
        <?php if (isset($_SESSION['receipt_record']['return']) AND (count($_SESSION['receipt_record']['return']) != 0)) { 
            $subject = 'BUKTI TRANSAKSI PENGEMBALIAN BUKU';    
        ?>
        <table>
            <tr><td colspan="2"><h2>BUKTI TRANSAKSI PENGEMBALIAN BUKU</h2></td></tr>
            <tr><td colspan="2"><h2><?php echo $sysconf['library_name'] ?></h2></td></tr>
            <tr><td colspan="2"><hr/></td></tr>
            <tr>
                <td width="20%"><?php echo date('d/m/Y', strtotime($_SESSION['receipt_record']['date'])); ?></td>
                <td width="80%"><?php echo date('h:i A', strtotime($_SESSION['receipt_record']['date'])); ?></td>
            </tr>
            <tr><td colspan="2"><hr/></td></tr>
            <tr></tr>
        </table>
        <br/>
        <table>
            <tr>
                <td>ID Anggota</td>
                <td width="2%">:</td>
                <td width="80%"><?php echo $_SESSION['receipt_record']['memberID']; ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><?php echo $_SESSION['receipt_record']['memberName']; ?></td>
            </tr>
            <tr>
                <td>Unit kerja</td>
                <td>:</td>
                <td><?php echo $_SESSION['receipt_record']['instName']; ?></td>
            </tr>
        </table>	
        <br/>
        <br/>
        <table>
            <tr><td colspan="5"><b>Daftar Pengembalian Buku</b></td></tr>
            <tr>
                <td width="5%">No.</td>
                <td width="20%">ID Buku</td>
                <td width="45%">Judul</td>
                <td width="15%">Batas</td>
                <td width="15%">Kembali</td>
            </tr>
            <tr><td colspan="5"><hr/></td></tr>
            <?php
            $i = 1;
            foreach ($_SESSION['receipt_record']['return'] as $ret) { ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $ret['itemCode']; ?></td>
                    <td><?php echo $ret['title']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($ret['dueDate'])); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($ret['returnDate'])); ?></td>
                </tr>
            <?php
                $i++;
            }
            ?>
            <tr><td colspan="5"><hr/></td></tr>
            <?php
                if(isset($_SESSION['receipt_record']['borrowed'])){
            ?>
            <tr><td colspan="5"><br/><br/></td></tr>
            <tr><td colspan="5"><b>Sisa Buku Dipinjam</b></td></tr>
            <tr>
                <td width="5%">No.</td>
                <td width="20%">ID Buku</td>
                <td width="45%">Judul</td>
                <td width="15%">Pinjam</td>
                <td width="15%">Batas</td>
            </tr>
            <tr><td colspan="5"><hr/></td></tr>
            <?php 
                $i = 1;
                foreach ($_SESSION['receipt_record']['borrowed'] as $book){ ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $book['itemCode']; ?></td>
                <td><?php echo $book['title']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($book['loanDate'])); ?></td>
                <td><?php echo date('d/m/Y', strtotime($book['dueDate'])); ?></td>
            </tr>
            <?php
                    $i++;
                }
                echo '<tr><td colspan="5"><hr/></td></tr>';
            } 
            ?>
        </table>
        <?php } ?>
        <br/><br/>
        <table>
        <?php if (isset($_SESSION['receipt_record']['loan']) || isset($_SESSION['receipt_record']['extend'])) { 
            $countLoan = isset($_SESSION['receipt_record']['loan']) ? count($_SESSION['receipt_record']['loan']) : 0;
            $countExtend = isset($_SESSION['receipt_record']['extend']) ? count($_SESSION['receipt_record']['extend']) : 0;    
        ?>
            <tr>
                <td width="25%"><b>Total buku dipinjam</b></td>
                <td width="1%"><b>:</b></td>
                <td><b><?php echo $countLoan + $countExtend.' eksemplar'; ?></b></td>
            </tr>
        <?php } ?>
            <tr>
                <td width="25%"><b>Petugas</b></td>
                <td width="1%"><b>:</b></td>
                <td><b><?php echo $_SESSION['realname']; ?></b></td>
            </tr>
        </table>
        <br/><br/>
        <table>
        <tr>	
        <td><hr/></td>
        <td style="width:1px; padding: 0 10px; white-space: nowrap;">PENGUMUMAN</td>
        <td><hr/></td>
        </tr>
        <tr>
            <td colspan="3">
                <ul style="padding-left: 20px;padding-right: 5px;text-align: justify;">
                    <li>Buku yang telah mencapai batas waktu pinjam mohon untuk dikembalikan sesuai dengan tanggal batas peminjaman tertera di struk ini.</li>
                    <li>Jika ingin memperpanjang masa peminjaman buku, harap menghubungi petugas perpustakaan melalui email: perpustakaan@bsn.go.id dengan menuliskan Judul dan ID Buku.</li>
                    <li>Perpanjangan masa pinjam buku maksimal 2 kali.</li>
                </ul>
            </td>
        </tr>
        </table>
<?php $buffer_receipt = ob_get_contents(); ob_end_clean(); echo $buffer_receipt; ?>
<?php
/* main content end */
$content = ob_get_clean();

$memberID = $_SESSION['receipt_record']['memberID'];
// create member Instance
$member = new member($dbs, $memberID);
// send e-mail
$status = $member->sendTransactionReceipt($subject, $content);
