@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
   
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">

                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <strong class="card-title">Astrologer Deatils</strong>
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="thumb-xl member-thumb m-b-10 center-block">
                        </div>

                        <table id="" class="table table-striped table-bordered">
                           <tr>
                            <th>profile Pic</th>
                            <td>@if(!empty($astrologerDetails['profile_pic']))
                                <img src="{{$astrologerDetails['profile_pic']}}" width="100px" height="150px" class="img-circle img-thumbnail" alt="profile-image">
                                @else
                                <img src="https://img.freepik.com/premium-vector/default-image-icon-vector-missing-picture-page-website-design-mobile-app-no-photo-available_87543-11093.jpg" class="img-circle img-thumbnail" alt="profile-image">
    
                                @endif
                            </td>
                            <th>Status</th>
                            <td>@if($astrologerDetails['status'] === '1')
                                <button type="button" class="btn btn-success">Active</button>
                                @elseif($astrologerDetails['status'] === '4')
                                <button type="button" class="btn btn-danger">Block</button>
                                @elseif($astrologerDetails['status'] === '0')
                                <button type="button" class="btn btn-warning">Pending</button>
                                @else
                                <button type="button" class="btn btn-danger">Reject</button>
                                @endif
                            </td>
                           </tr>
                           <tr>
                            <th>Display Name</th>
                            <td>{{$astrologerDetails['display_name']}}</td>
                            <th>Full Name</th>
                            <td>{{$astrologerDetails['full_name'] ?? 'N/A'}}</td>
                           </tr>
                           <tr>
                            <th>Mobile</th>
                            <td>{{$astrologerDetails['mobile'] ?? 'N/A'}}</td>
                            <th>Email</th>
                            <td>{{$astrologerDetails['email'] ?? 'N/A'}}</td>
                           </tr>
                           <tr>
                            <th>language</th>
                            <td>@if(!empty($astrologerDetails['language']))
                                {{ $astrologerDetails['language'] ?? ''}}
                                @else
                                N/A
                                @endif
                            </td>
                            <th>specialization</th>
                            <td>@if(!empty($astrologerDetails['specialization']))
                                {{ $astrologerDetails['specialization'] ?? ''}}
                                @else
                                N/A
                                @endif
                            </td>
                           </tr>
                           <tr>
                            <th>Social Media Link</th>
                            <td>@if(!empty($astrologerDetails['facebook_link']))
                                    <a href="{{url($astrologerDetails['facebook_link'])}}" title data-placement="top" data-toggle="tooltip" class="tooltips"><i class="fa fa-facebook"></i></a>
                                @endif
                                @if(!empty($astrologerDetails['linkedin_link']))
                                    <a href="{{url($astrologerDetails['linkedin_link'])}}" title data-placement="top" data-toggle="tooltip" class="tooltips"><i class="fa fa-linkedin-square"></i></a>
                                @endif
                                @if(!empty($astrologerDetails['instragram_link']))
                                <a href="{{url($astrologerDetails['instragram_link'])}}" title data-placement="top" data-toggle="tooltip" class="tooltips"><i class="fa fa-instagram"></i></a>
                                @endif
                                @if(!empty($astrologerDetails['youtube_link']))
                                    <a href="{{url($astrologerDetails['youtube_link'])}}" title data-placement="top" data-toggle="tooltip" class="tooltips"><i class="fa fa-youtube"></i></a>
                                @endif
                            </td>
                            <th>Change Status</th>
                            <td>
                                <form method="post" action="{{route('astrologer_status.change',$astrologer_id)}}" onsubmit="return validateForm()">
                                    <select class="form-select form-select-sm" aria-label=".form-select-sm example" id="status" name="status" onChange="filter()">
                                        <option selected>--select--</option>
                                        <option value="1">Approve</option>
                                        <option value="4">Block</option>
                                        <option value="3">Reject</option>
                                    </select><br><br>
                                    <div id="inputContainer" style="display: none;">
    
                                        @csrf
                                        <label for="inputField">Comment:</label>
                                        <textarea type="text" id="comment" name="comment"></textarea><br>
    
    
                                    </div>
                                    <input class="btn btn-success" type="submit" name="submit" value="submit">
                                </form>
                            </td>
                            
                           </tr>
                           
                           
                        </table>
                        
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>More Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="default-tab">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <a class="nav-item nav-link active" id="about_me-tab" data-toggle="tab" href="#about_me" role="tab" aria-controls="about_me" aria-selected="true">ABOUT ME</a>
                                    <a class="nav-item nav-link" id="document-tab" data-toggle="tab" href="#document" role="tab" aria-controls="document" aria-selected="false">DOCUMENT</a>
                                    <a class="nav-item nav-link" id="certification-tab" data-toggle="tab" href="#certification" role="tab" aria-controls="certification" aria-selected="false">CERTIFICATION</a>
                                    <a class="nav-item nav-link" id="bank_details-tab" data-toggle="tab" href="#bank_details" role="tab" aria-controls="bank_details" aria-selected="false">BANK DETAILS</a>
                                    <a class="nav-item nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">DETAILS</a>
                                    
                                    
                                </div>
                            </nav>
                            <div class="tab-content pl-3 pt-2" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="about_me" role="tabpanel" aria-labelledby="nav-home-tab">

                                    <p>
                                        @if(!empty($astrologerDetails['short_bio']))
                                        {{$astrologerDetails['short_bio']}}
                                        @else
                                        N/A
                                        @endif
                                    </p>

                                    <div class="m-t-30">
                                        <h4> Year Of Experience</h4>
                                        <div class=" p-t-10">
                                            @if(!empty($astrologerDetails['year_of_experience']))
                                            <h4 class="text-primary m-b-5">{{$astrologerDetails['year_of_experience']}} Years</h4>
                                            @else
                                            <h4 class="text-primary m-b-5">N/A</h4>
                                            @endif
                                        </div>
                                        <hr>
                                        <h4> Rating</h4>
                                        <div class=" p-t-10">
                                            @if(!empty($astrologerDetails['rating']))
                                            <h5 class="text-primary m-b-5" style="color:#99982c;"><i class="fa fa-star"> </i> {{round($astrologerDetails['rating'],1)}}</h5>
                                            @else
                                            <h5 class="text-primary m-b-5" style="color:#99982c;">N/A</h5>
                                            @endif
                                        </div>
                                        <hr>
                                        <h4> Rate Price (Caht/Call)</h4>
                                        <div class=" p-t-10">
                                            @if(!empty($astrologerDetails['rate_price']))
                                            <h5 class="text-primary m-b-5">₹ {{$astrologerDetails['rate_price']}}.00 / min</h5>
                                            @else
                                            <h5 class="text-primary m-b-5">₹ 0.00</h5>
                                            @endif
                                        </div>
                                        <hr>

                                    </div>

                                </div>
                                <div class="tab-pane fade" id="document" role="tabpanel" aria-labelledby="nav-profile-tab">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="gal-detail thumb">
                                                <a href="#" class="image-popup" title="Screenshot-2">
                                                    @if(!empty($astrologerDetails['goverment_id_proof_pic']))
                                                    <img src="{{asset($astrologerDetails['goverment_id_proof_pic'])}}" class="thumb-img" alt="work-thumbnail">
                                                    @else
                                                    <img src="https://img.freepik.com/premium-vector/default-image-icon-vector-missing-picture-page-website-design-mobile-app-no-photo-available_87543-11093.jpg" class="thumb-img" alt="work-thumbnail">
                                                    @endif

                                                </a>
                                                <h4 class="text-center">
                                                    @if(!empty($astrologerDetails['govt_proof_name']))
                                                    {{$astrologerDetails['govt_proof_name']}}
                                                    @endif
                                                </h4>
                                                <div class="ga-border"></div>
                                                    <p class="text-muted text-center"><small>Government Proof</small></p>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="gal-detail thumb">
                                                <a href="#" class="image-popup" title="Screenshot-2">
                                                    @if(!empty($astrologerDetails['address_proof_pic']))
                                                    <img src="{{asset($astrologerDetails['address_proof_pic'])}}" class="thumb-img" alt="work-thumbnail">
                                                    @else
                                                    <img src="https://img.freepik.com/premium-vector/default-image-icon-vector-missing-picture-page-website-design-mobile-app-no-photo-available_87543-11093.jpg" class="thumb-img" alt="work-thumbnail">
                                                    @endif

                                                </a>
                                                <h4 class="text-center">
                                                    @if(!empty($astrologerDetails['address_proof_name']))
                                                    {{$astrologerDetails['address_proof_name']}}
                                                    @endif
                                                </h4>
                                                <div class="ga-border"></div>
                                                <p class="text-muted text-center"><small>Address Proof</small></p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="tab-pane fade" id="certification" role="tabpanel" aria-labelledby="nav-contact-tab">
                                    <div class="row">
                                        @if(!empty($astrologerDetails['astrologer_certification']))
                                        @foreach ($astrologerDetails['astrologer_certification'] as $certificate)
                                            <div class="col-sm-4">
                                                <div class="gal-detail thumb">
                                                    <a href="#" class="image-popup" title="Screenshot-2">
                                                        <img src="{{ $certificate['certification_pic'] }}" class="thumb-img" alt="work-thumbnail">
                                                    </a>
                                                    <div class="ga-border"></div>
                                                    <p class="text-muted text-center"><small>{{ $certificate['certification_name'] }}</small></p>
                                                </div>
                                            </div>
                                        @endforeach

                                        @else
                                            <div class="gal-detail thumb">
                                                <a href="#" class="image-popup" title="Screenshot-2">
                                                    <img src="https://img.freepik.com/premium-vector/default-image-icon-vector-missing-picture-page-website-design-mobile-app-no-photo-available_87543-11093.jpg" class="thumb-img" alt="work-thumbnail">
                                                </a>
                                                <div class="ga-border"></div>
                                                <p class="text-muted text-center"><small>Certification</small></p>
                                            </div>
                                        @endif


                                    </div>
                                </div>
                                <div class="tab-pane fade" id="bank_details" role="tabpanel" aria-labelledby="nav-contact-tab">
                                    <form role="form">
                                        <div class="form-group">
                                            <label for="FullName">Full Name</label>
                                            <input type="text" value="{{$astrologerDetails['astrologer_bank_details']->full_name ?? 'N/A'}}" id="FullName" class="form-control" readonly>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label for="Email">Bank Name</label>
                                            <input type="text" value="{{$astrologerDetails['astrologer_bank_details']->bank_name ?? 'N/A'}}" id="Email" class="form-control" readonly>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label for="Email">Account Number</label>
                                            <input type="email" value="{{$astrologerDetails['astrologer_bank_details']->account_number ?? 'N/A'}}" id="Email" class="form-control" readonly>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label for="Username">IFSC Code</label>
                                            <input type="text" value="{{$astrologerDetails['astrologer_bank_details']->ifsc_code ?? 'N/A'}}" id="Username" class="form-control" readonly>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label for="Username">UPI Id</label>
                                            <input type="text" value="{{$astrologerDetails['astrologer_bank_details']->upi_id ?? 'N/A'}}" id="Username" class="form-control" readonly>
                                            
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="nav-contact-tab">
                                    <form role="form">
                                        <div class="form-group">
                                            <label for="FullName">Full Name</label>
                                            @if(!empty($astrologerDetails['full_name']))
                                            <input type="text" value="{{$astrologerDetails['full_name']}}" id="FullName" class="form-control" readonly>
                                            @else
                                            <input type="text" value="N/A" id="FullName" class="form-control" readonly>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="Email">Mobile </label>
                                            @if(!empty($astrologerDetails['mobile']))
                                            <input type="text" value="{{$astrologerDetails['mobile']}}" id="Email" class="form-control" readonly>
                                            @else
                                            <input type="text" value="N/A" id="FullName" class="form-control" readonly>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="Email">Email</label>
                                            @if(!empty($astrologerDetails['email']))
                                            <input type="email" value="{{$astrologerDetails['email']}}" id="Email" class="form-control" readonly>
                                            @else
                                            <input type="text" value="N/A" id="FullName" class="form-control" readonly>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="Username">Display Name</label>
                                            @if(!empty($astrologerDetails['display_name']))
                                            <input type="text" value="{{$astrologerDetails['display_name']}}" id="Username" class="form-control" readonly>
                                            @else
                                            <input type="text" value="N/A" id="FullName" class="form-control" readonly>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="AboutMe">About Me</label>
                                            @if(!empty($astrologerDetails['short_bio']))
                                            <textarea style="height: 125px" id="AboutMe" class="form-control" readonly>{{$astrologerDetails['short_bio']}}</textarea>
                                            @else
                                            <textarea style="height: 125px" id="AboutMe" class="form-control" readonly>N/A</textarea>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- .animated -->
</div><!-- .content -->





@endsection