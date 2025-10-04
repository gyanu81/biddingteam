@extends('layouts.master')

@section('main-content')

<div class="main-container container-fluid">
                <!-- PAGE-HEADER -->
                <div class="page-header">
                    <h1 class="page-title">User</h1>
                    <div>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </div>
                </div>
                @if(Session::get('success'))
                <div class="alert alert-success" role="alert">
                    {{Session::get('success')}}
                </div>
                @endif
                
                <div class="section-body">
        	<div class="row">
	   			<div class="col-4 col-md-4 col-lg-4">
			    	<div class="card">
					    <div class="card-body card-profile">
					        <img class="profile-user-img img-responsive img-circle" src="{{ asset('upload/product/'.$users->image) }}" alt="User profile picture">
					        <h3 class="text-center">{{$users->fname}}  {{$users->lname}}</h3>
					        <p class="text-center">
							{{$users->type}}
					        </p>
													<p class="text-center">
														{{$users->department}}
																				</p>
					    </div>
					    <!-- /.box-body -->
					</div>
				</div>
	   			<div class="col-8 col-md-8 col-lg-8">
			    	<div class="card">
			    		<div class="card-body">
			    			<div class="profile-desc">
			    				<div class="single-profile">
			    					<p><b>First Name: </b> {{$users->fname}}</p>
			    				</div>
			    				<div class="single-profile">
			    					<p><b>Last Name: </b> {{$users->lname}}</p>
			    				</div>
			    				<div class="single-profile">
			    					<p><b>Email: </b> {{$users->email}}</p>
			    				</div>
			    				<div class="single-profile">
			    					<p><b>Phone: </b> {{$users->phone}}</p>
			    				</div>
			    				<div class="single-profile">
			    					<p><b>Username: </b> {{$users->username}}</p>
			    				</div>
			    			</div>
			    		</div>
			    	</div>
				</div>
        	</div>
        </div>

                <div class="row">
                    <div class="col-12 col-sm-12">
                        
                    </div>
                </div>
            </div>
@endsection
