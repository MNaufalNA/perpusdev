<?php if(isset($_GET['keywords']) && (!empty($_GET['keywords']))) :
if (($sysconf['enable_search_clustering'])) : ?>
  <div class="cluster-card">
    <div class="head-cluster">
      <h4><?php echo __('Search Cluster'); ?></h4>
    </div>

    <div id="search-cluster">
      <div class="cluster-loading"><?php echo __('Generating search cluster...');  ?></div>
    </div>

    <?php $p = $_GET['p'] ?>
    <script type="text/javascript">
      $(document).ready( function() {
        switch('<?php echo $p; ?>') {
          case 'repobuku': collection_type = 2; break;
          case 'repomajalah': collection_type = 3; break;
          case 'repoprosiding': collection_type = 4; break;
          case 'repobsnweekly': collection_type = 5; break;
          case 'repolaporankinerja': collection_type = 6; break;
          case 'repolaporanpenelitian': collection_type = 7; break;
          case 'reposkripsi': collection_type = 8; break;
          case 'repopublikasilain': collection_type = 9; break;
          default: collection_type = 0; // book
        }

        keywords = '';
        <?php if(isset($_GET['keywords'])){ ?>
          keywords = '<?php echo urlencode($_GET['keywords']); ?>';
        <?php } ?>

        $.ajax({
          url     : 'index.php?p=clustering_bsn&q='+keywords+'&collection_type='+collection_type+'&module=<?php echo $p; ?>',
          type    : 'GET',
          success : function(data, status, jqXHR) { $('#search-cluster').html(data); }
        });
      });
    </script>
  </div>
  <style>
    .no-padding{
      padding:0px;
    }
    ul.list-group li{
      padding:5px 10px;
    }
    ul.list-group{
      margin-bottom:0px;
    }
    .list-group-item:first-child, .list-group-item:last-child{
      border-radius: 0px;
    }
  </style>
<?php endif; ?>
<?php endif; ?>