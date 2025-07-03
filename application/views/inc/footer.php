<?php
$CI = &get_instance();
$profile_percentage = $this->CI->profile_percentage();
?>

<!--**********************************
            Footer start
        ***********************************-->
<div class="footer out-footer">
  <div class="copyright">
    <p>Copyright © Developed by <a href="https://iosoftsolutions.co/" target="_blank">iOSoft</a> <?= date('Y') ?></p>
  </div>
</div>
<!--**********************************
            Footer end
        ***********************************-->

<!--**********************************
           Support ticket button start
        ***********************************-->

<!--**********************************
           Support ticket button end
        ***********************************-->



</div>
<!--**********************************
        Main wrapper end
    ***********************************-->

<!--**********************************
        Scripts
    ***********************************-->

<script>
  function goBack() {
    window.history.back();
  }
</script>

<!-- Required vendors -->
<script src="<?= base_url() ?>assets/vendor/global/global.min.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script> -->
<script src="<?= base_url() ?>assets/vendor/moment/moment.min.js"></script>
<?php if ($page == 'Calendar') : ?>
  <script src="<?= base_url() ?>assets/vendor/fullcalendar/js/main.min.js"></script>
  <script>
    var calendar_events = null;

    function fullCalender(calendar_events) {

      /* initialize the external events
      	-----------------------------------------------------------------*/

      var containerEl = document.getElementById('external-events');
      if ($('#external-events').length > 0) {
        new FullCalendar.Draggable(containerEl, {
          itemSelector: '.external-event',
          eventData: function(eventEl) {
            return {
              title: eventEl.innerText.trim()
            }
          }

        });
      }
      /* initialize the calendar
      -----------------------------------------------------------------*/

      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl, {
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        selectable: true,
        selectMirror: true,
        select: function(arg) {
          var title = prompt('Event Title:');
          if (title) {
            calendar.addEvent({
              title: title,
              start: arg.start,
              end: arg.end,
              allDay: arg.allDay
            })
          }
          calendar.unselect()
        },

        editable: false,
        droppable: false, // this allows things to be dropped onto the calendar
        drop: function(arg) {
          // is the "remove after drop" checkbox checked?
          if (document.getElementById('drop-remove').checked) {
            // if so, remove the element from the "Draggable Events" list
            arg.draggedEl.parentNode.removeChild(arg.draggedEl);
          }
        },
        initialDate: '<?= date('Y-m-d') ?>',
        weekNumbers: true,
        navLinks: true, // can click day/week names to navigate views
        editable: false,
        selectable: false,
        nowIndicator: false,
        events: calendar_events
      });
      calendar.render();
      // alert(calendar_events);
    }

    jQuery(window).on('load', function() {
      $.ajax({
        url: "<?= site_url('calendar/general_calendar'); ?>",
        success: function(resp_data) {
          fullCalender(JSON.parse(resp_data));
        }
      });
    });
  </script>
<?php endif; ?>


<?php if($page == 'User Profile'):?>
<!-- Daterangepicker -->
<script src="<?= base_url() ?>assets/vendor/bootstrap-daterangepicker/daterangepicker.js"></script>
<!-- clockpicker -->
<script src="<?= base_url() ?>assets/vendor/clockpicker/js/bootstrap-clockpicker.min.js"></script>
<!-- asColorPicker -->
<script src="<?= base_url() ?>assets/vendor/jquery-asColor/jquery-asColor.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/jquery-asGradient/jquery-asGradient.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/jquery-asColorPicker/js/jquery-asColorPicker.min.js"></script>
<!-- Material color picker -->
<script src="<?= base_url() ?>assets/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- pickdate -->
<script src="<?= base_url() ?>assets/vendor/pickadate/picker.js"></script>
<script src="<?= base_url() ?>assets/vendor/pickadate/picker.time.js"></script>
<script src="<?= base_url() ?>assets/vendor/pickadate/picker.date.js"></script>
<!-- Daterangepicker -->
<script src="<?= base_url() ?>assets/js/plugins-init/bs-daterange-picker-init.js"></script>
<!-- Clockpicker init -->
<script src="<?= base_url() ?>assets/js/plugins-init/clock-picker-init.js"></script>
<!-- asColorPicker init -->
<script src="<?= base_url() ?>assets/js/plugins-init/jquery-asColorPicker.init.js"></script>
<!-- Material color picker init -->
<script src="<?= base_url() ?>assets/js/plugins-init/material-date-picker-init.js"></script>
<!-- Pickdate -->
<script src="<?= base_url() ?>assets/js/plugins-init/pickadate-init.js"></script>
<?php endif;?>


<script src="<?= base_url() ?>assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="<?= base_url() ?>assets/vendor/select2/js/select2.full.min.js"></script>
<script src="<?= base_url() ?>assets/js/plugins-init/select2-init.js"></script>

<!-- Toastr -->
<script src="<?= base_url() ?>assets/vendor/toastr/js/toastr.min.js"></script>
<!-- All init script -->
<script src="<?= base_url() ?>assets/js/plugins-init/toastr-init.js"></script>

<!-- Required vendors -->
<?php if ($page == 'Dashboard') : ?>
  <script src="<?= base_url() ?>assets/vendor/chart.js/Chart.bundle.min.js"> </script>
  <script src="<?= base_url() ?>assets/vendor/apexchart/apexchart.js"></script>
  <script src="<?= base_url() ?>assets/vendor/peity/jquery.peity.min.js"></script>
<?php endif; ?>

<!-- Dashboard -->
<?php if ($page == 'Dashboard') : ?>
  <script src="<?= base_url() ?>assets/js/dashboard/crm.js"></script>
  <script src="<?= base_url() ?>assets/js/dashboard/dashboard-1.js"></script>
  <script src="<?= base_url() ?>assets/vendor/draggable/draggable.js"></script>
  <script src="<?= base_url() ?>assets/vendor/swiper/js/swiper-bundle.min.js"></script>
  <script>
    var redial = function() {
      var options = {
        series: [<?= $profile_percentage ?>],
        chart: {
          type: "radialBar",
          offsetY: 0,
          height: 160,
          sparkline: {
            enabled: true,
          },
        },
        plotOptions: {
          radialBar: {
            startAngle: -180,
            endAngle: 180,
            track: {
              background: "#F1EAFF",
              strokeWidth: "100%",
              margin: 3,
            },

            hollow: {
              margin: 20,
              size: "60%",
              background: "transparent",
              image: undefined,
              imageOffsetX: 0,
              imageOffsetY: 0,
              position: "front",
            },

            dataLabels: {
              name: {
                show: false,
              },
              value: {
                offsetY: 5,
                fontSize: "24px",
                color: "#000000",
                fontWeight: 600,
              },
            },
          },
        },
        responsive: [{
          breakpoint: 1600,
          options: {
            chart: {
              height: 150,
            },
          },
        }, ],
        grid: {
          padding: {
            top: -10,
          },
        },
        stroke: {
          dashArray: 4,
          colors: "#6EC51E",
        },
        fill: {
          type: "gradient",
          colors: "#7A849B",
          gradient: {
            shade: "black",
            shadeIntensity: 0.15,
            inverseColors: false,
            opacityFrom: 1,
            opacityTo: 1,
            stops: [64, 43, 64, 0.5],
          },
        },
        labels: ["Average Results"],
      };

      var chart = new ApexCharts(document.querySelector("#redial"), options);
      chart.render();
    };
  </script>

<?php endif; ?>

<?php if (isset($table)) : ?>
  <?php if ($table) : ?>
    <!-- DataTables -->
    <script src="<?= base_url() ?>assets/vendor/tagify/dist/tagify.js"></script>
    <script src="<?= base_url() ?>assets/vendor/datatables/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url() ?>assets/vendor/datatables/js/dataTables.buttons.min.js"></script>
    <script src="<?= base_url() ?>assets/vendor/datatables/js/buttons.html5.min.js"></script>
    <script src="<?= base_url() ?>assets/vendor/datatables/js/jszip.min.js"></script>
    <script src="<?= base_url() ?>assets/js/plugins-init/datatables.init.js"></script>

    <script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <?php endif; ?>
<?php endif; ?>

<!-- For Datatables -->
<?php if (isset($table)) : ?>
  <?php if ($table) : ?>
    <script>
      $(function() {
        $("#example1").DataTable({
          "responsive": true,
          "autoWidth": false,
        });
        $('#example2').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": false,
          "ordering": true,
          "info": true,
          "autoWidth": false,
          "responsive": true,
        });
      });
    </script>
  <?php endif; ?>
<?php endif; ?>

<!-- Apex Chart -->

<?php if ($page == 'Dashboard') : ?>
  <!-- Vectormap -->
  <script src="<?= base_url() ?>assets/vendor/jqvmap/js/jquery.vmap.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/jqvmap/js/jquery.vmap.world.js"></script>
  <script src="<?= base_url() ?>assets/vendor/jqvmap/js/jquery.vmap.usa.js"></script>
<?php endif; ?>

<script src="<?= base_url() ?>assets/vendor/bootstrap-datetimepicker/js/moment.js"></script>
<script src="<?= base_url() ?>assets/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>

<?php if ($page == 'Invoice Templates') : ?>
  <!-- asColorPicker -->
  <script src="<?= base_url() ?>assets/vendor/jquery-asColor/jquery-asColor.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/jquery-asGradient/jquery-asGradient.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/jquery-asColorPicker/js/jquery-asColorPicker.min.js"></script>
  <!-- Material color picker -->
  <script src="<?= base_url() ?>assets/vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
  <!-- Clockpicker init -->
  <script src="<?= base_url() ?>assets/js/plugins-init/clock-picker-init.js"></script>
  <!-- asColorPicker init -->
  <script src="<?= base_url() ?>assets/js/plugins-init/jquery-asColorPicker.init.js"></script>
<?php endif; ?>

<script src="<?= base_url() ?>assets/vendor/sweetalert2/dist/sweetalert2.min.js"></script>
<!-- <script src="<?= base_url() ?>assets/js/plugins-init/sweetalert.init.js"></script> -->

<script>
  ClassicEditor
    .create(document.querySelector('.ckeditor'))
    .catch(error => {
      console.error(error);
    });
</script>

<script src="<?= base_url() ?>assets/js/custom.js"></script>
<script src="<?= base_url() ?>assets/js/deznav-init.js"></script>
<script src="<?= base_url() ?>assets/js/demo.js"></script>
<script src="<?= base_url() ?>assets/js/styleSwitcher.js"></script>

<?php if ($page == 'Billing') : ?>
  <script src="<?= base_url() ?>assets/js/jquery.countdown.js"></script>
  <script>
    $('[data-countdown]').each(function() {
      var $this = $(this),
        finalDate = $(this).data('countdown');
      $this.countdown(finalDate, function(event) {
        $this.html(event.strftime('%D days %H:%M:%S'));
      });
    });
  </script>
<?php endif; ?>

<!-- code-highlight -->
<script src="<?= base_url() ?>assets/js/highlight.min.js"></script>
<script>
  hljs.highlightAll();
  hljs.configure({
    ignoreUnescapedHTML: true
  })
</script>

<script>
  document.addEventListener('DOMContentLoaded', (event) => {
    document.querySelectorAll('pre code').forEach((el) => {
      hljs.highlightElement(el);
    });
  });
</script>

<?php if ($page == 'Billing') : ?>
  <script>
    $(document).ready(function() {

      $('#pay_sasa').on('submit', function(event) {
        event.preventDefault();

        $('#submit_btn').html('').html('Processing <i class="fa fa-spinner"></i>');
        $("#submit_btn").attr("disabled", true);

        $.ajax({
          url: '<?php echo site_url('billing/pay_sasa'); ?>',
          type: 'POST',
          data: $('#pay_sasa').serialize(),
          success: function(output) {
            console.log(output);
            var obj = JSON.parse(output);
            if (obj.resp == 1) {
              swal(
                'Payment initiated!',
                obj.message,
                'success'
              );
              setTimeout(function() {
                window.location.reload();
              }, 15000);
            } else {
              swal(
                'Failed',
                obj.message,
                'error'
              );
              $('#submit_btn').html('').html('PAY NOW');
              $('#submit_btn').removeAttr('disabled');
            }
          }
        });
      });
    });
  </script>

<?php endif; ?>
</body>

</html>