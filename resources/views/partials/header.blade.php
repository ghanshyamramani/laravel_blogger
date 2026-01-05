{{--HEADER START--}}
	<header>
		<div class="header-area header-area1 d-none d-lg-block" id="header">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="header-elements">
							
							<div class="site-logo">
								
								<a href="{{ route('pages.home') }}">
                                    <img src="{{ asset('assets/img/logo/header-logo1.png') }}" alt="vexon" />
                                </a>
							</div>

							<div class="main-menu-ex main-menu-ex1">
								<ul>
									<li>
										<a href="{{ route('pages.home') }}">Home</a>                                        
										
									</li>

									<li class="dropdown-menu-parrent">
										<a href="{{ route('pages.blogs.index') }}" class="main1">Blog </a>										
									</li>

									<li class="dropdown-menu-parrent">
										<a href="{{ route('pages.posts.index') }}" class="main1"> Posts </a>
										
									</li>

									<li class="dropdown-menu-parrent">
										<a href="{{ route('pages.categories.index') }}" class="main1">Categories</a>										
									</li>

									<li class="dropdown-menu-parrent">
										<a href="#" class="main1">Pages <i class="fa-solid fa-angle-down"></i></a>
										<ul>											
											<li><a href="{{ route('pages.contacts') }}">Contact Us</a></li>											
											<li><a href="{{ route('404.index') }}">404</a></li>
										</ul>
									</li>

									<li class="dropdown-menu-parrent">
										<a href="#" class="main1">Account <i class="fa-solid fa-angle-down"></i></a>
										<ul class="nav-menu">
											@guest
												<li><a href="{{ route('auth.login') }}" class="nav-link">Login</a></li>
												<li><a href="{{ route('auth.signup') }}" class="nav-link">Sign Up</a></li>
												<li><a href="{{ route('auth.forgot') }}" class="nav-link">Forgot</a></li>
												<li><a href="{{ route('auth.reset') }}" class="nav-link">Reset Password</a></li>
												<li><a href="{{ route('auth.verify') }}" class="nav-link">Verify</a></li>
											@endguest

											@auth
												<li style="display:flex; align-items:center; gap:10px;">
													<form action="{{ route('auth.logout') }}" method="POST" style="margin:0; padding:0;">
														@csrf
														<button type="submit" style="background:none; border:none; padding:0; margin:0; color:#007bff; cursor:pointer; font-size:1rem; line-height:1.5;">
															Logout
														</button>
													</form>
													<a href="#" style="color:#007bff; text-decoration:none; font-size:1rem; line-height:1.5;">Profile</a>
												</li>
											@endauth
										</ul>
									</li>
								</ul>
							</div>

							<div class="header1-buttons">
								<div class="vl-search-top">
									<button class="search-open-btn"><i class="fa-regular fa-magnifying-glass"></i></button>
								</div>
								<a class="theme-btn1" href="sigup.html">Subscribe </a>
								@auth
									<div class="user-info">
										<img src="{{ asset('assets/img/icons/user.svg') }}" alt="User Icon" class="user-icon" />
										<span>{{ auth()->user()->name }}</span>
									</div>
								@endauth
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	
	{{-- HEADER END --}}