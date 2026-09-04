 @extends('frontend.main_master')
 
 @section('main')

 


     <!-- Inner Banner -->
        <div class="inner-banner inner-bg6">
            <div class="container">
                <div class="inner-title">
                    <ul>
                        <li>
                            <a href="{{url('/')}}">Home</a>
                        </li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li>User Dashboard </li>
                    </ul>
                    <h3>User Dashboard</h3>
                </div>
            </div>
        </div>
        <!-- Inner Banner End -->

        <!-- Service Details Area -->
        <div class="service-details-area pt-100 pb-70">
            <div class="container">
                <div class="row">
                     <div class="col-lg-3">
                        @include('frontend.dashboard.user_menu')
                    </div>
                      
                     @php 

                        $userId = Auth::guard('auth')->user()->id;

                        $total_completed_bookings = \App\Models\Booking::where('user_id', $userId)
                            ->where('payment_status', 1)
                            ->count();

                        $total_pending_bookings = \App\Models\Booking::where('user_id', $userId)
                            ->where('payment_status', 0)
                            ->count();

                        $total_bookings = \App\Models\Booking::where('user_id', $userId)
                            ->count();


                     @endphp

                    <div class="col-lg-9">
                        <div class="service-article">
                            

                            <div class="service-article-title">
                                <h2>User Dashboard </h2>
                            </div>

                            <div class="service-article-content">
                            <div class="row">

        <div class="col-md-4">
<div class="card text-white bg-primary mb-3" style="max-width: 18rem;">
  <div class="card-header">Total Booking</div>
  <div class="card-body">
   <h1 class="card-title" style="font-size: 45px;">{{ $total_bookings }} Total</h1>
    
  </div>
</div>                   
         </div>

             <div class="col-md-4">
<div class="card text-white bg-warning mb-3" style="max-width: 18rem;">
  <div class="card-header">Pending Booking </div>
  <div class="card-body">
    <h1 class="card-title" style="font-size: 45px;">{{ $total_pending_bookings }} Pending</h1>
    
  </div>
</div>                   
         </div>


             <div class="col-md-4">
<div class="card text-white bg-success mb-3" style="max-width: 18rem;">
  <div class="card-header">Complete Booking</div>
  <div class="card-body">
    <h1 class="card-title" style="font-size: 45px;">{{ $total_completed_bookings }} Complete</h1>
    
  </div>
</div>                   
         </div>




                                
                            </div>    
                               
                            </div>
 
                            
                        </div>
                    </div>

                   
                </div>
            </div>
        </div>

    

 @endsection