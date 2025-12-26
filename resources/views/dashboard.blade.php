@extends('adminLayout.adminHeader')
@section('admin-page')

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Toastr JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<!-- Pusher JavaScript -->
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

<script>
    Pusher.logToConsole = true;

    // Initialize Pusher
    var pusher = new Pusher('a257258cc0ecab900f89', {
        cluster: 'ap2'
    });

    // Subscribe to the channel
    var channel = pusher.subscribe('astrologerstatus');

    // Bind to the event
    channel.bind('event.astrologerstatus', function(data) {
        console.log('Received data:', data[0].online+ ' '+data[0].busy); // Debugging line

        // Display Toastr notification with icons and inline content
        if (data && data[0]) {
            const online = data[0].online;
            const busy = data[0].busy;

            // Update the chart data
            astrologerChart.data.datasets[0].data = [online, busy];
            astrologerChart.update(); // Refresh the chart with new data

            // toastr.info(
            //     `<div class="notification-content">
            //         <i class="fas fa-user"></i> <span>   ${data[0].online}</span>
            //         <i class="fas fa-book" style="margin-left: 20px;"></i> <span>  ${data[0].busy}</span>
            //     </div>`,
            //     'New Live Notification',
            //     {
            //         closeButton: true,
            //         progressBar: true,
            //         timeOut: 0, // Set timeOut to 0 to make it persist until closed
            //         extendedTimeOut: 0, // Ensure the notification stays open
            //         positionClass: 'toast-top-right',
            //         enableHtml: true
            //     }
            // );

            
        } else {
            console.error('Invalid data received:', data);
        }
    });

    // Debugging line
    pusher.connection.bind('connected', function() {
        console.log('Pusher connected');
    });
</script>



<!-- Content -->
<div class="content">
    <div class="card-body">
        
        <!-- Animated -->
        <div class="animated fadeIn">
            <!-- Widgets  -->
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><span class="count">{{$active_astrologer ?? 0}}</span></div>
                                        <div class="stat-heading">Active Astrologers</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-4">
                                    <i class="pe-7s-users"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><span class="count">{{$pending_astrologer ?? 0}}</span></div>
                                        <div class="stat-heading">Pending Astrologer</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-3">
                                    <i class="fa fa-user"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">

                                        <div class="stat-heading">Active Users</div>
                                        <div class="stat-text"><span class="count">{{$active_user ?? 0}}</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="pe-7s-cash"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><span class="count">{{$transactions ?? 0}}</span></div>
                                        <div class="stat-heading">Transactions</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-4">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><span class="count">{{$withdrawal_amount ?? 0}}</span></div>
                                        <div class="stat-heading">Withdrawal Amount</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fa fa-briefcase"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">

                                        <div class="stat-heading">Total Sessions Amount</div>
                                        <div class="stat-text"><span class="count">{{$session_price ?? 0}}</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-3">
                                    <i class="fa fa-bookmark"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><span class="count">{{$monthlysessions ?? 0}}</span></div>
                                        <div class="stat-heading">Monthly Sessions</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="fa fa-shopping-cart"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><span class="count">{{$monthly_purchase ?? 0}}</span></div>
                                        <div class="stat-heading">Monthly Purchase</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-5">
                                    <i class="fa fa-fire"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">

                                        <div class="stat-heading">Monthly Puja Booking</div>
                                        <div class="stat-text"><span class="count">{{$monthly_puja_booking ?? 0}}</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Widgets -->

            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body">

                            <canvas id="astrologerGraph" width="400" height="200"></canvas>

                        </div>
                    </div>
                </div>

                
                <div class="col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <iframe 
                                src="https://calendar.google.com/calendar/embed?src=2b6ba1feaf09753d0c0fa04e614c5ffd7a557efe30f28c220a67bd16d2ada4db@group.calendar.google.com&ctz=Asia/Kolkata" 
                                style="border: 0" 
                                width="700" 
                                height="350" 
                                frameborder="0" 
                                scrolling="no">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>

        </div>


    {{--
    pusher test from pusher.com by debug console
    <script>

        // Enable pusher logging - don't include this in production
        Pusher.logToConsole = true;

        var pusher = new Pusher('a257258cc0ecab900f89', {
        cluster: 'ap2'
        });

        var channel = pusher.subscribe('my-channel');
        channel.bind('my-event', function(data) {
        alert(JSON.stringify(data));
        });
    </script>

    <body>
    <h1>Pusher Test</h1>
    <p>
        Try publishing an event to channel <code>my-channel</code>
        with event name <code>my-event</code>.
    </p>
    </body> --}}


        

        <!-- .animated -->
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>    
    
    <script>
        
        const ctx = document.getElementById('astrologerGraph').getContext('2d');
        const astrologerChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Online', 'Busy'],
                datasets: [{
                    label: 'Astrologer Live Chart',
                    data: [{{$online}}, {{$busy}}],
                    backgroundColor: ['#4CAF50', '#FF5722'],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true }
                }
            }
        });

    </script>
    



    @endsection