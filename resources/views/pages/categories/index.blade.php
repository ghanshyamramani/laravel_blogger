@extends('layouts.app')

@section('title', 'Laravel Blogger')

@section('content')
    <!--===== BLOG AREA START=======-->

	<div class="blog1 sp bg1 _relative">
		<div class="container">
			<div class="row">
				<div class="row">
					<div class="col-lg-10 m-auto text-center">
						<div class="categories-buttons">
							<ul class="nav nav-pills" id="pills-tab" role="tablist">
								<li class="nav-item" role="presentation">
									<button class="nav-link active" id="category-tab1-tab" data-bs-toggle="pill" data-bs-target="#category-tab1" type="button" role="tab" aria-controls="category-tab1" aria-selected="true">Social Media</button>
								</li>
								<li class="nav-item" role="presentation">
									<button class="nav-link" id="category-tab2-tab" data-bs-toggle="pill" data-bs-target="#category-tab2" type="button" role="tab" aria-controls="category-tab2" aria-selected="false">Digital Innovation</button>
								</li>
								<li class="nav-item" role="presentation">
									<button class="nav-link" id="category-tab3-tab" data-bs-toggle="pill" data-bs-target="#category-tab3" type="button" role="tab" aria-controls="category-tab3" aria-selected="false">UI/UX</button>
								</li>
								<li class="nav-item" role="presentation">
									<button class="nav-link" id="category-tab4-tab" data-bs-toggle="pill" data-bs-target="#category-tab4" type="button" role="tab" aria-controls="category-tab4" aria-selected="false">Business</button>
								</li>
								<li class="nav-item" role="presentation">
									<button class="nav-link" id="category-tab5-tab" data-bs-toggle="pill" data-bs-target="#category-tab5" type="button" role="tab" aria-controls="category-tab5" aria-selected="false">Technology</button>
								</li>
								<li class="nav-item" role="presentation">
									<button class="nav-link" id="category-tab6-tab" data-bs-toggle="pill" data-bs-target="#category-tab6" type="button" role="tab" aria-controls="category-tab6" aria-selected="false">Technology</button>
								</li>
								<li class="nav-item" role="presentation">
									<button class="nav-link" id="category-tab7-tab" data-bs-toggle="pill" data-bs-target="#category-tab7" type="button" role="tab" aria-controls="category-tab7" aria-selected="false">Technology</button>
								</li>
							</ul>
						</div>
					</div>
				</div>

				<div class="col-lg-12">
					<div class="tab-content categories-content-tab" id="pills-tabContent">
						<div class="tab-pane fade show active" id="category-tab1" role="tabpanel" aria-labelledby="category-tab1-tab">
							<div class="blog1-posts-area">
								<div class="row">
									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="100">
										<div class="blog1-single-box">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image1.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Art of Building a Strong Personal Brand on Social Media</a></h4>
												<p class="mt-16">This post explores strategies to help create an authentic and memorable brand presence on social media that resonates with audience.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author1.png" alt="vexon" />
														</div>
														<span class="author-text">Kimberly Mastrangelo</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box sm:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image2.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Proven Strategies to Boost Your Social Media Metrics</a></h4>
												<p class="mt-16">Engagement is key to building a loyal following. Learn techniques for crafting posts that invite interaction, encouraging shares.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Kathy Pacheco</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 21, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box sm:mt-30 md:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image3.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand’s</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Power of Storytelling: How to Make Your Brand’s Voice Stand Out</a></h4>
												<p class="mt-16">Discover ways to create relatable and impactful stories that reinforce your brand and keep followers coming back.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author3.png" alt="vexon" />
														</div>
														<span class="author-text">Corina McCoy</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 2, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="500">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image4.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Content</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Mastering Content Calendars: A Guide to Consistent and Strategic.</a></h4>
												<p class="mt-16">Consistency is crucial for success on social media. This guide helps you create an effective content calendar to stay organized.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author4.png" alt="vexon" />
														</div>
														<span class="author-text">Rodger Struck</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="250">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image5.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Trending</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Social Media Trends for 2024: What to Watch and How to Adapt </a></h4>
												<p class="mt-16">The social media landscape evolves quickly. Stay ahead of the curve by understanding key trends for 2024,</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Rhonda Rhodes</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image6.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand Consistency</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Creating a Visual Identity: Tips for Aesthetic and Brand Consistency </a></h4>
												<p class="mt-16">This post covers tips on color schemes, fonts, and visuals to keep your profile visually appealing and cohesive.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Katie Sims</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="350">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image7.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Gen - Z</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">How to Build Authentic Connections with the New Generation</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">David Elson</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image8.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Harnessing Analytics: Using Data to Refine Your Social Media Strategy</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Kenneth Allen</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="450">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image9.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">From Follower to Customer: Turning Social Engagement into Sales</a></h4>
												<p class="mt-16">Transforming followers into customers requires a solid strategy. This post offers insights on using social media as a powerful tool convert.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Judith Rodriguez</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="space60"></div>
								<div class="row" data-aos-offset="50" data-aos="fade-up" data-aos-duration="400">
									<div class="col-12 m-auto">
										<div class="theme-pagination text-center">
											<ul>
												<li>
													<a href="#"><i class="fa-solid fa-angle-left"></i></a>
												</li>
												<li><a class="active" href="#">01</a></li>
												<li><a href="#">02</a></li>
												<li>...</li>
												<li><a href="#">12</a></li>
												<li>
													<a href="#"><i class="fa-solid fa-angle-right"></i></a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="category-tab2" role="tabpanel" aria-labelledby="category-tab2-tab">
							<div class="blog1-posts-area">
								<div class="row">
									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="100">
										<div class="blog1-single-box">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image5.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Trending</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Social Media Trends for 2024: What to Watch and How to Adapt </a></h4>
												<p class="mt-16">The social media landscape evolves quickly. Stay ahead of the curve by understanding key trends for 2024,</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Rhonda Rhodes</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box sm:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image2.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Proven Strategies to Boost Your Social Media Metrics</a></h4>
												<p class="mt-16">Engagement is key to building a loyal following. Learn techniques for crafting posts that invite interaction, encouraging shares.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Kathy Pacheco</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 21, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box sm:mt-30 md:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image3.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand’s</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Power of Storytelling: How to Make Your Brand’s Voice Stand Out</a></h4>
												<p class="mt-16">Discover ways to create relatable and impactful stories that reinforce your brand and keep followers coming back.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author3.png" alt="vexon" />
														</div>
														<span class="author-text">Corina McCoy</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 2, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="500">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image4.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Content</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Mastering Content Calendars: A Guide to Consistent and Strategic.</a></h4>
												<p class="mt-16">Consistency is crucial for success on social media. This guide helps you create an effective content calendar to stay organized.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author4.png" alt="vexon" />
														</div>
														<span class="author-text">Rodger Struck</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="250">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image1.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Art of Building a Strong Personal Brand on Social Media</a></h4>
												<p class="mt-16">This post explores strategies to help create an authentic and memorable brand presence on social media that resonates with audience.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author1.png" alt="vexon" />
														</div>
														<span class="author-text">Kimberly Mastrangelo</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image6.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand Consistency</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Creating a Visual Identity: Tips for Aesthetic and Brand Consistency </a></h4>
												<p class="mt-16">This post covers tips on color schemes, fonts, and visuals to keep your profile visually appealing and cohesive.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Katie Sims</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="350">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image7.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Gen - Z</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">How to Build Authentic Connections with the New Generation</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">David Elson</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image8.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Harnessing Analytics: Using Data to Refine Your Social Media Strategy</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Kenneth Allen</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="450">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image9.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">From Follower to Customer: Turning Social Engagement into Sales</a></h4>
												<p class="mt-16">Transforming followers into customers requires a solid strategy. This post offers insights on using social media as a powerful tool convert.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Judith Rodriguez</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="space60"></div>
								<div class="row" data-aos-offset="50" data-aos="fade-up" data-aos-duration="400">
									<div class="col-12 m-auto">
										<div class="theme-pagination text-center">
											<ul>
												<li>
													<a href="#"><i class="fa-solid fa-angle-left"></i></a>
												</li>
												<li><a class="active" href="#">01</a></li>
												<li><a href="#">02</a></li>
												<li>...</li>
												<li><a href="#">12</a></li>
												<li>
													<a href="#"><i class="fa-solid fa-angle-right"></i></a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="category-tab3" role="tabpanel" aria-labelledby="category-tab3-tab">
							<div class="blog1-posts-area">
								<div class="row">
									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="100">
										<div class="blog1-single-box">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image4.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Content</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Mastering Content Calendars: A Guide to Consistent and Strategic.</a></h4>
												<p class="mt-16">Consistency is crucial for success on social media. This guide helps you create an effective content calendar to stay organized.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author4.png" alt="vexon" />
														</div>
														<span class="author-text">Rodger Struck</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box sm:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image2.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Proven Strategies to Boost Your Social Media Metrics</a></h4>
												<p class="mt-16">Engagement is key to building a loyal following. Learn techniques for crafting posts that invite interaction, encouraging shares.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Kathy Pacheco</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 21, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box sm:mt-30 md:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image3.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand’s</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Power of Storytelling: How to Make Your Brand’s Voice Stand Out</a></h4>
												<p class="mt-16">Discover ways to create relatable and impactful stories that reinforce your brand and keep followers coming back.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author3.png" alt="vexon" />
														</div>
														<span class="author-text">Corina McCoy</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 2, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="500">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image1.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Art of Building a Strong Personal Brand on Social Media</a></h4>
												<p class="mt-16">This post explores strategies to help create an authentic and memorable brand presence on social media that resonates with audience.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author1.png" alt="vexon" />
														</div>
														<span class="author-text">Kimberly Mastrangelo</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="250">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image5.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Trending</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Social Media Trends for 2024: What to Watch and How to Adapt </a></h4>
												<p class="mt-16">The social media landscape evolves quickly. Stay ahead of the curve by understanding key trends for 2024,</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Rhonda Rhodes</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image6.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand Consistency</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Creating a Visual Identity: Tips for Aesthetic and Brand Consistency </a></h4>
												<p class="mt-16">This post covers tips on color schemes, fonts, and visuals to keep your profile visually appealing and cohesive.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Katie Sims</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="350">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image7.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Gen - Z</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">How to Build Authentic Connections with the New Generation</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">David Elson</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image8.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Harnessing Analytics: Using Data to Refine Your Social Media Strategy</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Kenneth Allen</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="450">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image9.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">From Follower to Customer: Turning Social Engagement into Sales</a></h4>
												<p class="mt-16">Transforming followers into customers requires a solid strategy. This post offers insights on using social media as a powerful tool convert.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Judith Rodriguez</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="space60"></div>
								<div class="row" data-aos-offset="50" data-aos="fade-up" data-aos-duration="400">
									<div class="col-12 m-auto">
										<div class="theme-pagination text-center">
											<ul>
												<li>
													<a href="#"><i class="fa-solid fa-angle-left"></i></a>
												</li>
												<li><a class="active" href="#">01</a></li>
												<li><a href="#">02</a></li>
												<li>...</li>
												<li><a href="#">12</a></li>
												<li>
													<a href="#"><i class="fa-solid fa-angle-right"></i></a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="category-tab4" role="tabpanel" aria-labelledby="category-tab4-tab">
							<div class="blog1-posts-area">
								<div class="row">
									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="100">
										<div class="blog1-single-box">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image1.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Art of Building a Strong Personal Brand on Social Media</a></h4>
												<p class="mt-16">This post explores strategies to help create an authentic and memorable brand presence on social media that resonates with audience.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author1.png" alt="vexon" />
														</div>
														<span class="author-text">Kimberly Mastrangelo</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box sm:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image2.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Proven Strategies to Boost Your Social Media Metrics</a></h4>
												<p class="mt-16">Engagement is key to building a loyal following. Learn techniques for crafting posts that invite interaction, encouraging shares.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Kathy Pacheco</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 21, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box sm:mt-30 md:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image3.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand’s</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Power of Storytelling: How to Make Your Brand’s Voice Stand Out</a></h4>
												<p class="mt-16">Discover ways to create relatable and impactful stories that reinforce your brand and keep followers coming back.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author3.png" alt="vexon" />
														</div>
														<span class="author-text">Corina McCoy</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 2, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="500">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image4.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Content</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Mastering Content Calendars: A Guide to Consistent and Strategic.</a></h4>
												<p class="mt-16">Consistency is crucial for success on social media. This guide helps you create an effective content calendar to stay organized.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author4.png" alt="vexon" />
														</div>
														<span class="author-text">Rodger Struck</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="250">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image5.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Trending</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Social Media Trends for 2024: What to Watch and How to Adapt </a></h4>
												<p class="mt-16">The social media landscape evolves quickly. Stay ahead of the curve by understanding key trends for 2024,</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Rhonda Rhodes</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image6.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand Consistency</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Creating a Visual Identity: Tips for Aesthetic and Brand Consistency </a></h4>
												<p class="mt-16">This post covers tips on color schemes, fonts, and visuals to keep your profile visually appealing and cohesive.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Katie Sims</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="350">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image7.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Gen - Z</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">How to Build Authentic Connections with the New Generation</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">David Elson</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image8.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Harnessing Analytics: Using Data to Refine Your Social Media Strategy</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Kenneth Allen</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="450">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image9.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">From Follower to Customer: Turning Social Engagement into Sales</a></h4>
												<p class="mt-16">Transforming followers into customers requires a solid strategy. This post offers insights on using social media as a powerful tool convert.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Judith Rodriguez</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="space60"></div>
								<div class="row" data-aos-offset="50" data-aos="fade-up" data-aos-duration="400">
									<div class="col-12 m-auto">
										<div class="theme-pagination text-center">
											<ul>
												<li>
													<a href="#"><i class="fa-solid fa-angle-left"></i></a>
												</li>
												<li><a class="active" href="#">01</a></li>
												<li><a href="#">02</a></li>
												<li>...</li>
												<li><a href="#">12</a></li>
												<li>
													<a href="#"><i class="fa-solid fa-angle-right"></i></a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="category-tab5" role="tabpanel" aria-labelledby="category-tab5-tab">
							<div class="blog1-posts-area">
								<div class="row">
									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="100">
										<div class="blog1-single-box">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image1.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Art of Building a Strong Personal Brand on Social Media</a></h4>
												<p class="mt-16">This post explores strategies to help create an authentic and memorable brand presence on social media that resonates with audience.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author1.png" alt="vexon" />
														</div>
														<span class="author-text">Kimberly Mastrangelo</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box sm:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image2.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Proven Strategies to Boost Your Social Media Metrics</a></h4>
												<p class="mt-16">Engagement is key to building a loyal following. Learn techniques for crafting posts that invite interaction, encouraging shares.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Kathy Pacheco</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 21, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box sm:mt-30 md:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image3.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand’s</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Power of Storytelling: How to Make Your Brand’s Voice Stand Out</a></h4>
												<p class="mt-16">Discover ways to create relatable and impactful stories that reinforce your brand and keep followers coming back.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author3.png" alt="vexon" />
														</div>
														<span class="author-text">Corina McCoy</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 2, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="500">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image4.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Content</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Mastering Content Calendars: A Guide to Consistent and Strategic.</a></h4>
												<p class="mt-16">Consistency is crucial for success on social media. This guide helps you create an effective content calendar to stay organized.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author4.png" alt="vexon" />
														</div>
														<span class="author-text">Rodger Struck</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="250">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image5.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Trending</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Social Media Trends for 2024: What to Watch and How to Adapt </a></h4>
												<p class="mt-16">The social media landscape evolves quickly. Stay ahead of the curve by understanding key trends for 2024,</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Rhonda Rhodes</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image6.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand Consistency</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Creating a Visual Identity: Tips for Aesthetic and Brand Consistency </a></h4>
												<p class="mt-16">This post covers tips on color schemes, fonts, and visuals to keep your profile visually appealing and cohesive.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Katie Sims</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="350">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image7.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Gen - Z</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">How to Build Authentic Connections with the New Generation</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">David Elson</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image8.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Harnessing Analytics: Using Data to Refine Your Social Media Strategy</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Kenneth Allen</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="450">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image9.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">From Follower to Customer: Turning Social Engagement into Sales</a></h4>
												<p class="mt-16">Transforming followers into customers requires a solid strategy. This post offers insights on using social media as a powerful tool convert.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Judith Rodriguez</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="space60"></div>
								<div class="row" data-aos-offset="50" data-aos="fade-up" data-aos-duration="400">
									<div class="col-12 m-auto">
										<div class="theme-pagination text-center">
											<ul>
												<li>
													<a href="#"><i class="fa-solid fa-angle-left"></i></a>
												</li>
												<li><a class="active" href="#">01</a></li>
												<li><a href="#">02</a></li>
												<li>...</li>
												<li><a href="#">12</a></li>
												<li>
													<a href="#"><i class="fa-solid fa-angle-right"></i></a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="category-tab6" role="tabpanel" aria-labelledby="category-tab6-tab">
							<div class="blog1-posts-area">
								<div class="row">
									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="100">
										<div class="blog1-single-box">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image1.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Art of Building a Strong Personal Brand on Social Media</a></h4>
												<p class="mt-16">This post explores strategies to help create an authentic and memorable brand presence on social media that resonates with audience.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author1.png" alt="vexon" />
														</div>
														<span class="author-text">Kimberly Mastrangelo</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box sm:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image2.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Proven Strategies to Boost Your Social Media Metrics</a></h4>
												<p class="mt-16">Engagement is key to building a loyal following. Learn techniques for crafting posts that invite interaction, encouraging shares.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Kathy Pacheco</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 21, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box sm:mt-30 md:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image3.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand’s</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Power of Storytelling: How to Make Your Brand’s Voice Stand Out</a></h4>
												<p class="mt-16">Discover ways to create relatable and impactful stories that reinforce your brand and keep followers coming back.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author3.png" alt="vexon" />
														</div>
														<span class="author-text">Corina McCoy</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 2, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="500">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image4.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Content</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Mastering Content Calendars: A Guide to Consistent and Strategic.</a></h4>
												<p class="mt-16">Consistency is crucial for success on social media. This guide helps you create an effective content calendar to stay organized.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author4.png" alt="vexon" />
														</div>
														<span class="author-text">Rodger Struck</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="250">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image5.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Trending</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Social Media Trends for 2024: What to Watch and How to Adapt </a></h4>
												<p class="mt-16">The social media landscape evolves quickly. Stay ahead of the curve by understanding key trends for 2024,</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Rhonda Rhodes</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image6.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand Consistency</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Creating a Visual Identity: Tips for Aesthetic and Brand Consistency </a></h4>
												<p class="mt-16">This post covers tips on color schemes, fonts, and visuals to keep your profile visually appealing and cohesive.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Katie Sims</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="350">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image7.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Gen - Z</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">How to Build Authentic Connections with the New Generation</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">David Elson</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image8.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Harnessing Analytics: Using Data to Refine Your Social Media Strategy</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Kenneth Allen</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="450">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image9.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">From Follower to Customer: Turning Social Engagement into Sales</a></h4>
												<p class="mt-16">Transforming followers into customers requires a solid strategy. This post offers insights on using social media as a powerful tool convert.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Judith Rodriguez</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="space60"></div>
								<div class="row" data-aos-offset="50" data-aos="fade-up" data-aos-duration="400">
									<div class="col-12 m-auto">
										<div class="theme-pagination text-center">
											<ul>
												<li>
													<a href="#"><i class="fa-solid fa-angle-left"></i></a>
												</li>
												<li><a class="active" href="#">01</a></li>
												<li><a href="#">02</a></li>
												<li>...</li>
												<li><a href="#">12</a></li>
												<li>
													<a href="#"><i class="fa-solid fa-angle-right"></i></a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="category-tab7" role="tabpanel" aria-labelledby="category-tab7-tab">
							<div class="blog1-posts-area">
								<div class="row">
									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="100">
										<div class="blog1-single-box">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image1.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Art of Building a Strong Personal Brand on Social Media</a></h4>
												<p class="mt-16">This post explores strategies to help create an authentic and memorable brand presence on social media that resonates with audience.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author1.png" alt="vexon" />
														</div>
														<span class="author-text">Kimberly Mastrangelo</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box sm:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image2.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Proven Strategies to Boost Your Social Media Metrics</a></h4>
												<p class="mt-16">Engagement is key to building a loyal following. Learn techniques for crafting posts that invite interaction, encouraging shares.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Kathy Pacheco</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 21, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box sm:mt-30 md:mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image3.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand’s</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">The Power of Storytelling: How to Make Your Brand’s Voice Stand Out</a></h4>
												<p class="mt-16">Discover ways to create relatable and impactful stories that reinforce your brand and keep followers coming back.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author3.png" alt="vexon" />
														</div>
														<span class="author-text">Corina McCoy</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 2, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="500">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image4.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Content</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Mastering Content Calendars: A Guide to Consistent and Strategic.</a></h4>
												<p class="mt-16">Consistency is crucial for success on social media. This guide helps you create an effective content calendar to stay organized.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author4.png" alt="vexon" />
														</div>
														<span class="author-text">Rodger Struck</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="250">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image5.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Trending</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Social Media Trends for 2024: What to Watch and How to Adapt </a></h4>
												<p class="mt-16">The social media landscape evolves quickly. Stay ahead of the curve by understanding key trends for 2024,</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Rhonda Rhodes</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="300">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image6.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Brand Consistency</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Creating a Visual Identity: Tips for Aesthetic and Brand Consistency </a></h4>
												<p class="mt-16">This post covers tips on color schemes, fonts, and visuals to keep your profile visually appealing and cohesive.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Katie Sims</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Nov 6, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="350">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image7.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Gen - Z</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">How to Build Authentic Connections with the New Generation</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">David Elson</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="400">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image8.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">Harnessing Analytics: Using Data to Refine Your Social Media Strategy</a></h4>
												<p class="mt-16">Gen Z is reshaping digital interaction. Learn what matters to this generation and how to create authentic, meaningful content.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author5.png" alt="vexon" />
														</div>
														<span class="author-text">Kenneth Allen</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-offset="50" data-aos-duration="400" data-aos-delay="450">
										<div class="blog1-single-box mt-30">
											<div class="thumbnail image-anime">
												<img src="assets/img/blog/blog1-image9.png" alt="vexon" />
											</div>
											<div class="heading1">
												<div class="social-area">
													<a href="#" class="social">Social Media</a>
													<a href="#" class="time"><img src="assets/img/icons/time1.svg" alt="vexon" /> 3 min read</a>
												</div>
												<h4><a href="blog-single.html">From Follower to Customer: Turning Social Engagement into Sales</a></h4>
												<p class="mt-16">Transforming followers into customers requires a solid strategy. This post offers insights on using social media as a powerful tool convert.</p>
												<div class="author-area">
													<div class="author">
														<div class="author-tumb">
															<img src="assets/img/blog/blog1-author2.png" alt="vexon" />
														</div>
														<span class="author-text">Judith Rodriguez</span>
													</div>
													<div class="date">
														<span><img src="assets/img/icons/date1.svg" alt="vexon" /> Oct 26, 2024 </span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="space60"></div>
								<div class="row" data-aos-offset="50" data-aos="fade-up" data-aos-duration="400">
									<div class="col-12 m-auto">
										<div class="theme-pagination text-center">
											<ul>
												<li>
													<a href="#"><i class="fa-solid fa-angle-left"></i></a>
												</li>
												<li><a class="active" href="#">01</a></li>
												<li><a href="#">02</a></li>
												<li>...</li>
												<li><a href="#">12</a></li>
												<li>
													<a href="#"><i class="fa-solid fa-angle-right"></i></a>
												</li>
											</ul>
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

	<!--===== BLOG AREA END=======-->
@endsection