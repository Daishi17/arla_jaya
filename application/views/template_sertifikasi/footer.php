      <footer class="main-footer">
          <div class="footer-left">
              &copy; WLA-JMTM 2025
          </div>
          <div class="footer-right">

          </div>
      </footer>
      </div>
      </div>

      <!-- ckeditor -->

      <!-- General JS Scripts -->
      <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/locale/id.js"></script>

      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/stisla.js"></script>

      <!-- JS Libraies -->
      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/datatable/datatables.min.js"></script>
      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/datatable/dataTables.bootstrap4.min.js"></script>
      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/datatable/dataTables.select.min.js"></script>
      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/datatable/jquery-ui.min.js"></script>
      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/datatable/modules-datatables.js"></script>



      <!-- Template JS File -->
      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/scripts.js"></script>
      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/custom.js"></script>
      <!-- JS Libraies -->
      <script src="<?= base_url('assets/stisla_master') ?>/node_modules/chart.js/dist/Chart.min.js"></script>
      <!-- Page Specific JS File -->
      <script src="<?= base_url('assets/stisla_master') ?>/assets/js/page/modules-chartjs.js"></script>
      <!-- Page Specific JS File -->
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.js"></script>

      <!-- dataTables -->
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

      <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
      <script>
          $(document).ready(function() {
              $('.select2').select2();
          });
      </script>


      <script>
          document.querySelectorAll('[data-toggle="sidebar"]').forEach(el => {
              el.addEventListener('click', function(e) {
                  e.preventDefault();
                  document.querySelector('.main-sidebar').classList.toggle('active');
              });
          });
      </script>
      </body>

      </html>