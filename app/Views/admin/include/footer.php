<footer class="main-footer">
    <div class="footer-left">
        Copyright &copy; 2019 <div class="bullet"></div> Design By <a href="#">Redstar</a>
    </div>
    <div class="footer-right">
    </div>
</footer>
</div>
</div>
<!-- General JS Scripts -->
<script src="<?= site_url().ADMIN_ASSETS_URL?>js/app.min.js"></script>
<!-- Custom JS File -->
<script src="<?= site_url().ADMIN_ASSETS_URL?>js/scripts.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/prism/prism.js"></script>

<script src="<?= site_url().ADMIN_ASSETS_URL?>js/custom.js"></script>

<?php if($page == "dashboard"){?>
<!-- JS Libraies -->
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/echart/echarts.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/chartjs/chart.min.js"></script>
<!-- Page Specific JS File -->
<script src="<?= site_url().ADMIN_ASSETS_URL?>js/page/index.js"></script>
<?php } ?>
<?php if($page == "form") { ?>
    

<?php }?>
<?php if($page == "table") { ?>
<!-- Page Specific JS File -->
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/datatables.min.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/export-tables/dataTables.buttons.min.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/export-tables/buttons.flash.min.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/export-tables/jszip.min.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/export-tables/pdfmake.min.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/export-tables/vfs_fonts.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/export-tables/buttons.print.min.js"></script>
<script src="<?= site_url().ADMIN_ASSETS_URL?>js/page/datatables.js"></script>
<?php }?>
<!-- Template JS File -->

</body>


</html>