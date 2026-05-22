
<div class="relative pt-10 pb-10 pattern2 bg-background-color bg-background-color-dark1 cover-image pb-9" data-image-src="<?=$banner?>">
			<div class="header-text1 mb-0 pb-5">
				<div class="container">
					<div class="row">
						<div class="col-xl-8 col-lg-12 col-md-12 d-block mx-auto">
							<div class="text-center text-white ">
								<h1 class="mb-2"><span class="font-weight-semibold"><?=$title?></span></h1>
								<div class=" d-inline-flex">
									<div class="rating-star sm block my-rating-5" data-stars="5s">
									</div>  <a class="text-white" href="javascript:void(0)"><?=$reviews?></a>
								</div> 
							</div>
						</div>
					</div>
				</div>
			</div><!-- /header-text -->
			<div class="details-absolute">
				<div class="d-sm-flex container">
					<div><a href="javascript:void(0)" class="text-white d-inline-block me-4 "><i class="fe fe-map-pin text-white me-2"></i><?=$itinerary?></a></div>
					<div class="ms-auto"><a href="javascript:void(0)" class="text-white d-inline-block mt-2 mt-sm-0"><i class="fe fe-calendar text-white me-2 fs-14"></i><?=$category?></a></div>
				</div>
			</div>
		</div>

<!--BreadCrumb-->
		<div class="bg-white border-bottom">
			<div class="container">
				<div class="page-header">
					<h4 class="page-title">🏷️ <?=$price?></h4>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="index.php">Home</a></li>
						<li class="breadcrumb-item"><a href="<?=$categorylink?>.php">Categories</a></li>
						<li class="breadcrumb-item active" aria-current="page">Tours Details</li>
					</ol>
				</div>
			</div>
		</div>
		<!--/BreadCrumb-->