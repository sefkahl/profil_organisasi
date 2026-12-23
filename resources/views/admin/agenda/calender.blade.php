  @extends('layouts.master')
  @section('title', 'Agenda Kegiatan')
  @section('content')
  <section class="content">
      <div class="container-fluid">
            <div class="row">
               <div class="col-md-3">
               <div class="sticky-top mb-3">
               <div class="card">
               <div class="card-header">
               <h4 class="card-title">Event Yang Akan Datang</h4>
            </div>
               <div class="card-body">
               <div id="external-events">
                  @foreach ($agenda as $item)
                     <div class="external-event bg-white border rounded shadow-sm p-2 mb-3" style="border-left: 20px solid {{ $item->warna }} !important;">
                     <a href="{{ route('agenda.edit', $item->id) }}" class="text-dark d-block" style="text-decoration: none;">
                     <div class="font-weight-bold mb-2"> {{ $item->nama_agenda }}
                  </div>
                  <div>
                     <i class="far fa-calendar-alt mr-2"></i> {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}
                     @if ($item->tanggal_selesai) - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') }}
                     @endif
                     </div>
                  <div>
                  <i class="far fa-clock mr-2"></i>  {{ $item->waktu_mulai }}
                  @if ($item->waktu_selesai) - {{ $item->waktu_selesai }}
                  @endif
                  </div>
                  </a>
                  </div>
                @endforeach
            </div>
               </div>
                  </div>
                  <div class="card">
                  <div class="card-body">
                  <div class="btn-group" style="width: 100%; margin-bottom: 10px;">
                  <a href="{{ route('agenda.create') }}" class="btn btn-primary">Tambah Agenda</a>
               </div>
            </div>
               </div>
                  </div>
                  </div>
                  <div class="col-md-9">
                  <div class="card card-primary ">
                  <div class="card-body p-0">
                  <div id="calendar">
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
  @endsection
  @push('scripts')
  <script>
     $(function() {
        function ini_events(ele) {
           ele.each(function() {
              var eventObject = {
                 title: $.trim($(this).text())
              }
              $(this).data('eventObject', eventObject)

              $(this).draggable({
                 zIndex: 1070,
                 revert: true,
                 revertDuration: 0
              })

           })
        }
        ini_events($('#external-events div.external-event'))
        var date = new Date()
        var d = date.getDate(),
           m = date.getMonth(),
           y = date.getFullYear()
        var Calendar = FullCalendar.Calendar;
        var Draggable = FullCalendarInteraction.Draggable;
        var containerEl = document.getElementById('external-events');
        var checkbox = document.getElementById('drop-remove');
        var calendarEl = document.getElementById('calendar');
        new Draggable(containerEl, {
           itemSelector: '.external-event',
           eventData: function(eventEl) {
              console.log(eventEl);
              return {
                 title: eventEl.innerText,
                 backgroundColor: window.getComputedStyle(eventEl, null).getPropertyValue(
                    'background-color'),
                 borderColor: window.getComputedStyle(eventEl, null).getPropertyValue(
                    'background-color'),
                 textColor: window.getComputedStyle(eventEl, null).getPropertyValue('color'),
              };
           }
        });
        var calendar = new Calendar(calendarEl, {
           locale: 'id',
           plugins: ['bootstrap', 'interaction', 'dayGrid', 'timeGrid'],
           header: {
              left: 'prev,next today',
              center: 'title',
              right: 'dayGridMonth,timeGridWeek,timeGridDay'
           },
           buttonText: {
              today: 'Hari Ini',
              month: 'Bulan',
              week: 'Minggu',
              day: 'Hari'
           },
           events: "{{ route('agenda.events') }}",
           editable: true,
           droppable: true,
           drop: function(info) {
              if (checkbox.checked) {
                 info.draggedEl.parentNode.removeChild(info.draggedEl);
              }
           }
        });
        calendar.render();
        var currColor = '#3c8dbc'
        var colorChooser = $('#color-chooser-btn')
        $('#color-chooser > li > a').click(function(e) {
           e.preventDefault()
           currColor = $(this).css('color')
           $('#add-new-event').css({
              'background-color': currColor,
              'border-color': currColor
           })
        })
        $('#add-new-event').click(function(e) {
           e.preventDefault()
           var val = $('#new-event').val()
           if (val.length == 0) {
              return
           }
           var event = $('<div />')
           event.css({
              'background-color': currColor,
              'border-color': currColor,
              'color': '#fff'
           }).addClass('external-event')
           event.html(val)
           $('#external-events').prepend(event)
           ini_events(event)
           $('#new-event').val('')
        })
     })
  </script>
  @endpush