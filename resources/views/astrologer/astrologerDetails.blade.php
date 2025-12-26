<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">


    <title>Astro Vigya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/css/astro/custom.css')}}">
    <style type="text/css">
        body {
            margin-top: 20px;
            background: #f5f5f5;
        }


        .card-box {
            padding: 20px;
            box-shadow: 0 2px 15px 0 rgba(0, 0, 0, 0.06), 0 2px 0 0 rgba(0, 0, 0, 0.02);
            -webkit-border-radius: 5px;
            border-radius: 5px;
            -moz-border-radius: 5px;
            background-clip: padding-box;
            margin-bottom: 20px;
            background-color: #ffffff;
        }

        .header-title {
            text-transform: uppercase;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.04em;
            line-height: 16px;
            margin-bottom: 8px;
        }

        .social-links li a {
            -webkit-border-radius: 50%;
            background: #EFF0F4;
            border-radius: 50%;
            color: #7A7676;
            display: inline-block;
            height: 30px;
            line-height: 30px;
            text-align: center;
            width: 30px;
        }


        .portfolioFilter a {
            -moz-box-shadow: 0px 1px 2px 0px rgba(0, 0, 0, 0.1);
            -moz-transition: all 0.3s ease-out;
            -ms-transition: all 0.3s ease-out;
            -o-transition: all 0.3s ease-out;
            -webkit-box-shadow: 0px 1px 2px 0px rgba(0, 0, 0, 0.1);
            -webkit-transition: all 0.3s ease-out;
            box-shadow: 0px 1px 2px 0px rgba(0, 0, 0, 0.1);
            color: #333333;
            padding: 5px 10px;
            display: inline-block;
            transition: all 0.3s ease-out;
        }

        .portfolioFilter a:hover {
            background-color: #228bdf;
            color: #ffffff;
        }

        .portfolioFilter a.current {
            background-color: #228bdf;
            color: #ffffff;
        }

        .thumb {
            background-color: #ffffff;
            border-radius: 3px;
            box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.1);
            margin-top: 30px;
            padding-bottom: 10px;
            padding-left: 10px;
            padding-right: 10px;
            padding-top: 10px;
            width: 100%;
        }

        .thumb-img {
            border-radius: 2px;
            overflow: hidden;
            width: 100%;
        }

        .gal-detail h4 {
            margin: 16px auto 10px auto;
            width: 80%;
            white-space: nowrap;
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .gal-detail .ga-border {
            height: 3px;
            width: 40px;
            background-color: #228bdf;
            margin: 10px auto;
        }




        .tabs-vertical-env .tab-content {
            background: #ffffff;
            display: table-cell;
            margin-bottom: 30px;
            padding: 30px;
            vertical-align: top;
        }

        .tabs-vertical-env .nav.tabs-vertical {
            display: table-cell;
            min-width: 120px;
            vertical-align: top;
            width: 150px;
        }

        .tabs-vertical-env .nav.tabs-vertical li.active>a {
            background-color: #ffffff;
            border: 0;
        }

        .tabs-vertical-env .nav.tabs-vertical li>a {
            color: #333333;
            text-align: center;
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            white-space: nowrap;
        }

        .nav.nav-tabs>li.active>a {
            background-color: #ffffff;
            border: 0;
        }

        .nav.nav-tabs>li>a {
            background-color: transparent;
            border-radius: 0;
            border: none;
            color: #333333 !important;
            cursor: pointer;
            line-height: 50px;
            font-weight: 500;
            padding-left: 20px;
            padding-right: 20px;
            font-family: 'Roboto', sans-serif;
        }

        .nav.nav-tabs>li>a:hover {
            color: #228bdf !important;
        }

        .nav.tabs-vertical>li>a {
            background-color: transparent;
            border-radius: 0;
            border: none;
            color: #333333 !important;
            cursor: pointer;
            line-height: 50px;
            padding-left: 20px;
            padding-right: 20px;
        }

        .nav.tabs-vertical>li>a:hover {
            color: #228bdf !important;
        }

        .tab-content {
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
            color: #777777;
        }

        .nav.nav-tabs>li:last-of-type a {
            margin-right: 0px;
        }

        .nav.nav-tabs {
            border-bottom: 0;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
        }

        .navtab-custom li {
            margin-bottom: -2px;
        }

        .navtab-custom li a {
            border-top: 2px solid transparent !important;
        }

        .navtab-custom li.active a {
            border-top: 2px solid #228bdf !important;
        }

        .nav-tab-left.navtab-custom li a {
            border: none !important;
            border-left: 2px solid transparent !important;
        }

        .nav-tab-left.navtab-custom li.active a {
            border-left: 2px solid #228bdf !important;
        }

        .nav-tab-right.navtab-custom li a {
            border: none !important;
            border-right: 2px solid transparent !important;
        }

        .nav-tab-right.navtab-custom li.active a {
            border-right: 2px solid #228bdf !important;
        }

        .nav-tabs.nav-justified>.active>a,
        .nav-tabs.nav-justified>.active>a:hover,
        .nav-tabs.nav-justified>.active>a:focus,
        .tabs-vertical-env .nav.tabs-vertical li.active>a {
            border: none;
        }

        .nav-tabs>li.active>a,
        .nav-tabs>li.active>a:focus,
        .nav-tabs>li.active>a:hover,
        .tabs-vertical>li.active>a,
        .tabs-vertical>li.active>a:focus,
        .tabs-vertical>li.active>a:hover {
            color: #228bdf !important;
        }

        .nav.nav-tabs+.tab-content {
            background: #ffffff;
            margin-bottom: 20px;
            padding: 20px;
        }

        .progress.progress-sm .progress-bar {
            font-size: 8px;
            line-height: 5px;
        }
    </style>
</head>


<body>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <a href="javascript:history.go(-1)" type="button" class="btn btn-danger" style="margin-left: 17px;"><i class="fa fa-arrow-left "> Back</i></a>
    <div class="container-fuild">
        <div class="animated fadeIn">
            <div class="row">
                <div class="col-lg-3 col-md-4">
                    <div class="text-center card-box">
                        <div class="member-card">
                            <div class="thumb-xl member-thumb m-b-10 center-block">
                                @if(!empty($astrologerDetails['profile_pic']))
                                <img src="{{$astrologerDetails['profile_pic']}}" width="100px" height="150px" class="img-circle img-thumbnail" alt="profile-image">
                                @else
                                <img src="https://img.freepik.com/premium-vector/default-image-icon-vector-missing-picture-page-website-design-mobile-app-no-photo-available_87543-11093.jpg" class="img-circle img-thumbnail" alt="profile-image">

                                @endif
                            </div>
                            
                            <div class>
                                @if(!empty($astrologerDetails['display_name']))
                                <h4 class="m-b-5">{{$astrologerDetails['display_name']}}</h4>
                                @else
                                <h4 class="m-b-5">-</h4>
                                @endif
                            </div>
                            <div class="text-left m-t-40">
                                <p class="text-muted font-13"><strong>Full Name :</strong>
                                    @if(!empty($astrologerDetails['full_name']))
                                    <span class="m-l-15">{{$astrologerDetails['full_name']}}</span>
                                    @else
                                    <span class="m-l-15">N/A</span>
                                    @endif
                                </p>
                                <p class="text-muted font-13"><strong>Mobile :</strong><span class="m-l-15">{{$astrologerDetails['mobile']}}</span></p>
                                <p class="text-muted font-13"><strong>Email :</strong>
                                    <span class="m-l-15">
                                        @if(!empty($astrologerDetails['email']))
                                        <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="e68c898e88828983a68489899282839fc885898b">{{$astrologerDetails['email']}}</a>
                                        @else
                                        N/A
                                        @endif
                                    </span>
                                </p>



                                @if($astrologerDetails['status'] === '1')
                                <button type="button" class="btn btn-success">Active</button>
                                @elseif($astrologerDetails['status'] === '4')
                                <button type="button" class="btn btn-danger">Block</button>
                                @elseif($astrologerDetails['status'] === '0')
                                <button type="button" class="btn btn-warning">Pending</button>
                                @else
                                <button type="button" class="btn btn-danger">Reject</button>
                                @endif


                            </div><br>
                            <ul class="social-links list-inline m-t-40 text-left">
                                @if(!empty($astrologerDetails['facebook_link']))
                                <li>
                                    <a href="{{url($astrologerDetails['facebook_link'])}}" title data-placement="top" data-toggle="tooltip" class="tooltips" href data-original-title="Facebook"><i class="fa fa-facebook"></i></a>
                                </li>
                                @endif
                                @if(!empty($astrologerDetails['twitter_link']))
                                <li>
                                    <a href="{{url($astrologerDetails['instragram_link'])}}" title data-placement="top" data-toggle="tooltip" class="tooltips" href data-original-title="Facebook"><i class="fa fa-instagram"></i></a>
                                </li>
                                @endif
                                @if(!empty($astrologerDetails['instagram_link']))
                                <li>
                                    <a href="{{url($astrologerDetails['linkedin_link'])}}" title data-placement="top" data-toggle="tooltip" class="tooltips" href data-original-title="Facebook"><i class="fa fa-linkedin "></i></a>
                                </li>
                                @endif
                                @if(!empty($astrologerDetails['youtube_link']))
                                <li>
                                    <a href="{{url($astrologerDetails['youtube_link'])}}" title data-placement="top" data-toggle="tooltip" class="tooltips" href data-original-title="Skype"><i class="fa fa-youtube"></i></a>
                                </li>
                                @endif
                            </ul><br>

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

                        </div>
                    </div>
                    
                    <div class="card-box">

                        <div class="p-b-10">
                            <h5 style="font-weight: bold;">LANGUAGE :</h5>
                            @if(!empty($astrologerDetails['language']))
                            {{ $astrologerDetails['language'] }}
                            @else
                            N/A
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-box">

                        <div class="p-b-10">
                            <h5 style="font-weight: bold;">
                                SPECIALIZATIONS
                            </h5>
                            @if(!empty($astrologerDetails['specialization']))
                            {{ $astrologerDetails['specialization'] }}
                            @else
                            N/A
                            @endif
                        </div>
                    </div>
                    


                </div>
                <div class="col-md-8 col-lg-9">
                    <div class>
                        <div class>
                            <ul class="nav nav-tabs navtab-custom">
                                <li class="active">
                                    <a href="#home" data-toggle="tab" aria-expanded="false">
                                        <span class="visible-xs"><i class="fa fa-user"></i></span>
                                        <span class="hidden-xs">ABOUT ME</span>
                                    </a>
                                </li>
                                @if(!empty($astrologerDetails))
                                <li class>
                                    <a href="#profile" data-toggle="tab" aria-expanded="true">
                                        <span class="visible-xs"><i class="fa fa-photo"></i></span>
                                        <span class="hidden-xs">DOCUMENT</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#certification" data-toggle="tab" aria-expanded="true">
                                        <span class="visible-xs"><i class="fa fa-photo"></i></span>
                                        <span class="hidden-xs">CERTIFICATION</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#bank" data-toggle="tab" aria-expanded="true">
                                        <span class="visible-xs"><i class="fa fa-photo"></i></span>
                                        <span class="hidden-xs">BANK DETAILS</span>
                                    </a>
                                </li>
                                @endif
                                <li class>
                                    <a href="#settings" data-toggle="tab" aria-expanded="false">
                                        <span class="visible-xs"><i class="fa fa-cog"></i></span>
                                        <span class="hidden-xs">DETAILS</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane active" id="home">
                                    <p class="m-b-5">
                                        @if(!empty($astrologerDetails['short_bio']))
                                        {{$astrologerDetails['short_bio']}}
                                        @else
                                        N/A
                                        @endif
                                    </p>
                                    <hr>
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
                                @if(!empty($astrologerDetails))
                                <div class="tab-pane" id="profile">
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

                                <div class="tab-pane" id="certification">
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

                                <div class="tab-pane" id="bank">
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
                                @endif



                                <div class="tab-pane" id="settings">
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

    <div class="container">
        <div class="row">

            <div class="col-md-12">
                <div class="card">

                    <div class="card-header">
                        <strong class="card-title">Comment List</strong>
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Customer feedback</th>
                                    <th>Comment</th>
                                    <th>specification</th>
                                    <th>Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($comment_count > 0)
                                @foreach($comment_list as $comment)
                                <tr>
                                    <td>{{$comment->user_name->full_name}}</td>
                                    <td>{{$comment->customer_feedback->feedback_name ?? "N/A"}}</td>
                                    <td>{{$comment->feedback ?? "N/A"}}</td>
                                    <td>{{$comment->specification}}</td>
                                    <td>
                                        <?php 
                                        $a = $comment->rating;
                                        for ($i = 0; $i < $a; $i++) {
                                            echo "★";
                                        }
                                        ?>
                                    </td>
                                </tr>
                                @endforeach
                                @endif

                            </tbody>

                        </table>
                    </div>
                    <nav>
                        {{$comment_list->links()}}
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
    <script src="https://netdna.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script type="text/javascript">

    </script>
    <script>
        function filter() {
            var status = document.getElementById("status");
            var inputContainer = document.getElementById("inputContainer");

            if (status.value === "4" || status.value === "2" || status.value === "3") {
                inputContainer.style.display = "block";
            } else if (status.value === "1") {
                inputContainer.style.display = "none";
            }
        }

        function validateForm() {
            var isValid = true;
            var comment = document.getElementById('comment').value;
            var status = document.getElementById("status").value;
            console.log(status)

            if (comment.trim() === '' && status.trim() !== '1') {
                isValid = false;
                alert('Comment is required.');
            }

            return isValid;
        }
    </script>

</body>

</html>