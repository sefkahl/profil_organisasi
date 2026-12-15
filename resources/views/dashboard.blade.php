@extends('layouts.master')
@section('title', 'Dashboard')
@section('content')

<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-12">
            <div class="card bg-secondary text-white shadow-sm mt-3 mb-3">
               <div class="card-body py-3">
                  <div class="d-flex align-items-center">
                     <div class="mr-3"> <i class="fas fa-user-circle fa-5x"></i>
                     </div>
                     <div>
                        <h3 class="font-weight-bold mb-1"> Welcome back! {{ auth()->user()->username }} 👋</h3>
                        <h5 class="mb-0">Kelola konten website Anda dengan mudah dan praktis.</h5>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
               <div class="inner">
                  <h3 class="text-dark">{{ $totalUser }}</i></h3>
                  <p>User</p>
               </div>
               <div class="icon">
                  <i class="fas fa-user"></i>
               </div>
               <a href="{{route('user.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
         </div>
         <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
               <div class="inner">
                  <h3>{{$totalPengurus}}</h3>
                  <p>Total Pengurus</p>
               </div>
               <div class="icon">
                  <i class="fas fa-user-graduate"></i>
               </div>
               <a href="{{route('pengurus.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
         </div>
         <!-- ./col -->
         <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
               <div class="inner">
                  <h3>{{$totalBerita}}</h3>
                  <p>Berita</p>
               </div>
               <div class="icon">
                  <i class="fas fa-newspaper"></i>
               </div>
               <a href="{{route('berita.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
         </div>
         <!-- ./col -->
         <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
               <div class="inner">
                  <h3>{{$totalProgramKerja}}</h3>
                  <p>Program Kerja</p>
               </div>
               <div class="icon">
                  <i class="fas fa-tasks"></i>
               </div>
               <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
         </div>
      </div>
      
      <div class="row">
         <section class="col-lg-12 connectedSortable">
            <div class="card direct-chat direct-chat-primary">
               <div class="card-header">
                  <h3 class="card-title">Direct Chat</h3>
                  <div class="card-tools">
                     <span title="3 New Messages" class="badge badge-primary">3</span>
                     <button type="button" class="btn btn-tool" data-card-widget="collapse"> <i class="fas fa-minus"></i>
                     </button>
                     <button type="button" class="btn btn-tool" title="Contacts" data-widget="chat-pane-toggle"> <i class="fas fa-comments"></i>
                     </button>
                     <button type="button" class="btn btn-tool" data-card-widget="remove"> <i class="fas fa-times"></i>
                     </button>
                  </div>
               </div>
               <div class="card-body">
                  <div class="direct-chat-messages">
                     <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                           <span class="direct-chat-name float-left">Alexander Pierce</span>
                           <span class="direct-chat-timestamp float-right">23 Jan 2:00 pm</span>
                        </div>
                        <img class="direct-chat-img" src="#" alt="message user image">
                        <div class="direct-chat-text">
                           Is this template really for free? That's unbelievable!
                        </div>
                     </div>
                     <div class="direct-chat-msg right">
                        <div class="direct-chat-infos clearfix">
                           <span class="direct-chat-name float-right">Sarah Bullock</span>
                           <span class="direct-chat-timestamp float-left">23 Jan 2:05 pm</span>
                        </div>
                        <img class="direct-chat-img" src="" alt="message user image">
                        <div class="direct-chat-text">
                           You better believe it!
                        </div>
                     </div>
                     <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                           <span class="direct-chat-name float-left">Alexander Pierce</span>
                           <span class="direct-chat-timestamp float-right">23 Jan 5:37 pm</span>
                        </div>
                        <img class="direct-chat-img" src="" alt="message user image">
                        <div class="direct-chat-text">
                           Working with AdminLTE on a great new app! Wanna join?
                        </div>
                     </div>
                     <div class="direct-chat-msg right">
                        <div class="direct-chat-infos clearfix">
                           <span class="direct-chat-name float-right">Sarah Bullock</span>
                           <span class="direct-chat-timestamp float-left">23 Jan 6:10 pm</span>
                        </div>
                        <img class="direct-chat-img" src="" alt="message user image">
                        <div class="direct-chat-text">
                           I would love to.
                        </div>
                     </div>
                  </div>
                  <div class="direct-chat-contacts">
                     <ul class="contacts-list">
                        <li>
                           <a href="#">
                              <img class="contacts-list-img" src="" alt="User Avatar">
                              <div class="contacts-list-info">
                                 <span class="contacts-list-name">
                                    Count Dracula
                                    <small class="contacts-list-date float-right">2/28/2015</small>
                                 </span>
                                 <span class="contacts-list-msg">How have you been? I was...</span>
                              </div>
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="contacts-list-img" src="{{ url('template/dist/img/user7-128x128.jpg') }}" alt="User Avatar">
                              <div class="contacts-list-info">
                                 <span class="contacts-list-name">
                                    Sarah Doe
                                    <small class="contacts-list-date float-right">2/23/2015</small>
                                 </span>
                                 <span class="contacts-list-msg">I will be waiting for...</span>
                              </div>
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="contacts-list-img" src="" alt="User Avatar">
                              <div class="contacts-list-info">
                                 <span class="contacts-list-name">
                                    Nadia Jolie
                                    <small class="contacts-list-date float-right">2/20/2015</small>
                                 </span>
                                 <span class="contacts-list-msg">I'll call you back at...</span>
                              </div>
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="contacts-list-img" src="{{ url('template/dist/img/user5-128x128.jpg') }}" alt="User Avatar">
                              <div class="contacts-list-info">
                                 <span class="contacts-list-name">
                                    Nora S. Vans
                                    <small class="contacts-list-date float-right">2/10/2015</small>
                                 </span>
                                 <span class="contacts-list-msg">Where is your new...</span>
                              </div>
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="contacts-list-img" src="{{ url('template/dist/img/user6-128x128.jpg') }}" alt="User Avatar">
                              <div class="contacts-list-info">
                                 <span class="contacts-list-name">
                                    John K.
                                    <small class="contacts-list-date float-right">1/27/2015</small>
                                 </span>
                                 <span class="contacts-list-msg">Can I take a look at...</span>
                              </div>
                           </a>
                        </li>
                        <li>
                           <a href="#">
                              <img class="contacts-list-img" src="" alt="User Avatar">
                              <div class="contacts-list-info">
                                 <span class="contacts-list-name">
                                    Kenneth M.
                                    <small class="contacts-list-date float-right">1/4/2015</small>
                                 </span>
                                 <span class="contacts-list-msg">Never mind I found...</span>
                              </div>
                           </a>
                        </li>
                     </ul>
                  </div>
               </div>
               <div class="card-footer">
                  <form action="#" method="post">
                     <div class="input-group">
                        <input type="text" name="message" placeholder="Type Message ..." class="form-control">
                        <span class="input-group-append">
                           <button type="button" class="btn btn-primary">Send</button>
                        </span>
                     </div>
                  </form>
               </div>
            </div>
         </section>
      </div>
   </div>
</section>
  <section class="content">
     <div class="container-fluid">
        <div class="row">
           <div class="col-md-3">
              <div class="sticky-top mb-3">
                 <div class="card">
                    <div class="card-header">
                       <h4 class="card-title">Draggable Events</h4>
                    </div>
                     <div class="card-body">
                       <div id="external-events">
                          @foreach ($agenda as $item)
                          <div class="external-event text-white" style="background-color: {{ $item->warna }}">
                             <a href="{{ route('agenda.edit', $item->id) }}"class="text-white"> {{ $item->nama_agenda }} - {{ $item->tanggal_mulai }}</a>
                          </div>
                          @endforeach
                          <div class="checkbox">
                          </div>
                       </div>
                    </div>
                 </div>
                 <div class="card">
                    <div class="card-header">
                       <h3 class="card-title">Create Event</h3>
                    </div>
                    <div class="card-body">
                       <div class="btn-group" style="width: 100%; margin-bottom: 10px;">
                          <ul class="fc-color-picker" id="color-chooser">
                             <li><a class="text-primary" href="#"><i class="fas fa-square"></i></a></li>
                             <li><a class="text-warning" href="#"><i class="fas fa-square"></i></a></li>
                             <li><a class="text-success" href="#"><i class="fas fa-square"></i></a></li>
                             <li><a class="text-danger" href="#"><i class="fas fa-square"></i></a></li>
                             <li><a class="text-muted" href="#"><i class="fas fa-square"></i></a></li>
                          </ul>
                       </div>
                       <div class="input-group">
                          <input id="new-event" type="text" class="form-control" placeholder="Event Title">
                          <div class="input-group-append">
                             <button id="add-new-event" type="button" class="btn btn-primary">Add</button>
                          </div>
                       </div>
                    </div>
                 </div>
              </div>
           </div>
           <div class="col-md-9">
              <div class="card card-primary">
                 <div class="card-body p-0">
                    <div id="calendar"></div>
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
              var eventObject = { title: $.trim($(this).text()) }
              $(this).data('eventObject', eventObject)
              $(this).draggable({
                 zIndex: 1070,
                 revert: true, 
                 revertDuration: 0 
              })
           })
        }
        ini_events($('#external-events div.external-event'))
        var date  = new Date()
        var d     = date.getDate(),
           m      = date.getMonth(),
           y      = date.getFullYear()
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
                 backgroundColor: window.getComputedStyle(eventEl, null).getPropertyValue('background-color'),
                 borderColor: window.getComputedStyle(eventEl, null).getPropertyValue('background-color'),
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
           events:'{{ route("agenda.events") }}',
           editable: true,
           droppable: true,
           drop: function(info) {
              if (checkbox.checked) {info.draggedEl.parentNode.removeChild(info.draggedEl);}}
        });
        calendar.render();
        $('#calendar').fullCalendar()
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