<section class="sptb bg-white">

    <div class="container">
				
	<div class="section-title center-block text-center">
		
	<h2>You may also Like</h2>
    <p>Experience the magic of <b><?=$category?></b>, where every moment counts, and every memory lasts a lifetime.</p>
		
	</div>
 
	<div class="row">
		
		<?php
 
        for ($i = 0; $i <= ROUND(count($tours)-1); $i++) {
		
		?>
		
        <div class="col-lg-4 col-md-6">
	    <div class="card overflow-hidden">
        <div class="ieh-100">
			
        <div class="item-card9-img w-100">
			
        <div class="item-card9-imgs">
            <img src="./assets/images/<?=$categorylink?>/<?=$tours[$i][0]?>" alt="img" class="cover-image"> 
        </div>
        <div class="item-card9-icons">
            <a href="javascript:void(0)" class="item-card9-icons1 wishlist"> <i class="fa fa fa-share"></i></a>
        </div>
        <div class="item-cardreview-absolute bg-warning">
			<i class="fe fe-clock me-1"></i> <?=$category?>
		</div>
			
        </div>
			
		<div class="card border-0 mb-0 br-0">
        <div class="card-body h-100"> <div class="item-card9">
        
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
		
		<div class=""> <p class="mt-1 mb-3"></p> </div>
		
		<a href="javascript:void(0)" class="mt-1 mb-0 me-3 text-dark">
			<b><i class="fe fe-map-pin me-1"></i>Itinerary: </b>
			<?=$tours[$i][2]?>
		</a>
			
		</div> </div>
		
		<div class="card-body d-flex">															
		<a class="btn btn-primary" href="<?=$tours[$i][3]?>">Read More</a>
																	
			<div class="ms-auto">
			<span class="text-yellow"></span> Assist me to Book
				<a href="https://wa.me/918077959277?text=Hi, I need help regarding booking of - *<?=$tours[$i][1]?>*" target="_blank" class="text-dark">
				<span class="badge bg-success text-white ms-2">
					<font size="+2"><i class="fa fa-whatsapp"></i></font>
				</span>
				</a>
		    </div>
		</div>
		
		</div>
		</div>
	 </div>
  </div>
		
		<?php
			
		}
		
		?> 
		
	</div>
				
   </div>
	
</section>