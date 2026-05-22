<?php

$categorylink = 'golden-triangle-tours';
$category = 'Golden Triangle Tours';
$title = 'Golden Triangle Tours India | Fortunate Agra Tours';

$metadescription = 'Discover the best Golden Triangle Tours in India with Fortunate Agra Tours. Explore Delhi, Agra, and Jaipur with expertly guided cultural and heritage experiences.';

$metakeywords = 'Golden Triangle Tours, Delhi Agra Jaipur Tour, India Golden Triangle Trip, Golden Triangle Tour India, 3 Days Golden Triangle Tour, Golden Triangle Tour Package, Golden Triangle Itinerary, Delhi Agra Jaipur Holiday, North India Tour, Private Golden Triangle Tour';

$ogtitle = 'Golden Triangle Tours India | Fortunate Agra Tours';

$ogdescription = 'Embark on the iconic Golden Triangle Tour in India. Visit Delhi, Agra & Jaipur with comfort, luxury, and expert guides. Book your unforgettable journey now!';

$ogimage = 'https://fortunateagratours.com/golden-triangle-tours/golden-triangle-tour.jpg';

$ogurl = 'https://fortunateagratours.com/golden-triangle-tours.php';

$schemmarkup = '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Golden Triangle Tours in India",
  "description": "Explore India\'s cultural wonders with Fortunate Agra Tours through our curated Golden Triangle Tours covering Delhi, Agra, and Jaipur. Choose from a variety of multi-day experiences with private transportation and expert guides.",
  "url": "https://fortunateagratours.com/golden-triangle-tours.php",
  "numberOfItems": 3,
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "url": "https://fortunateagratours.com/golden-triangle-tour-3-days.php",
      "name": "Golden Triangle Tour 3 Days"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "url": "https://fortunateagratours.com/golden-triangle-tour-5-days.php",
      "name": "Golden Triangle Tour 5 Days"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "url": "https://fortunateagratours.com/golden-triangle-tour-with-tiger-safari.php",
      "name": "Golden Triangle Tour with Ranthambore"
    }
  ],
  "provider": {
    "@type": "Organization",
    "name": "Fortunate Agra Tours",
    "url": "https://fortunateagratours.com",
    "telephone": "+91 8077959277",
    "email": "info@fortunateagratours.com",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Fatehabad Rd, Tajganj",
      "addressLocality": "Agra",
      "addressRegion": "Uttar Pradesh",
      "postalCode": "282001",
      "addressCountry": "IN"
    }
  }
}
</script>';

?>

<?php

include('./header.php');

include('./category-banner.php');

?> 

<section class="sptb bg-white">

    <div class="container">
				
	<div class="section-title center-block text-center">

	<div class="item-card2-desc d-inline-flex mt-3 mb-2">

	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fe fe-users me-1 d-inline-block"></i> Skip the Line</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 border-end text-dark">
		<i class="fa fa-usd me-1 d-inline-block"></i> Free Cancellation</a>
	<a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fe fe-clock me-1 d-inline-block"></i> 24X7 Support</a> 

    </div>
		
	<h2>Golden Triangle Tours</h2>
	
	<p>Discover Our Golden Triangle Tours, where every moment echoes with history and grandeur.</p>
		
	</div>
 
	<div class="row">
		
		<?php
		
		 $tours = array ( 
  
                           array('golden-triangle-tour-3-days.jpg',
								 'Golden Triangle Tour 3 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-3-days.php'),
			 
			               array('golden-triangle-tour-4-days.jpg',
								 'Golden Triangle Tour 4 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-4-days.php'),
			 
                           array('golden-triangle-tour-5-days.jpg',
								 'Golden Triangle Tour 5 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-5-days.php'),
			               
			              array('golden-triangle-tour-6-days.jpg',
								 'Golden Triangle Tour 6 Days',
								 'Delhi - Agra - Fatehpur Sikri - Abhaneri - Jaipur',
								 './golden-triangle-tour-6-days.php'),
			 
			              array('golden-triangle-tour-7-days.jpg',
								 'Golden Triangle Tour 7 Days',
								 'Delhi - Agra -  Jaipur',
								 './golden-triangle-tour-7-days.php'),
			  
	
                          array('golden-triangle-tour-with-tiger-safari.jpg',
								 'Golden Triangle Tour with Tiger Safari',
								 'Delhi - Agra - Jaipur - Ranthambhore',
								 './golden-triangle-tour-with-tiger-safari.php'),
			 
			                array('golden-triangle-tour-with-mathura-vrindavan.jpg',
								 'Golden Triangle Tour with Mathura & Vrindavan',
								 'Delhi - Agra - Jaipur - Mathura - Vrindavan',
								 './golden-triangle-tour-with-mathura-vrindavan.php'),
			 
			 
			                   array('golden-triangle-tour-with-orcha-khajuraho.jpg',
								 'Golden Triangle Tour with Orcha & Khajuraho',
								 'Delhi - Agra - Jaipur - orcha - Khajuraho',
								 './golden-triangle-tour-with-orcha-khajuraho.php')
			 
			 
                        ); 
 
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
        
			
			<a href="<?=$tours[$i][3]?>" class="text-dark">
			<h4 class="font-weight-semibold2 mt-0 mb-1 leading-normal">
				<?=$tours[$i][1]?>
			</h4>
		</a>
			
			
		<div class> Rating: 
            <span class="custom-control-label">
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow"><i class="fa fa-star"></i></span>
			<span class="text-yellow me-2"><i class="fa fa-star"></i></span>
			</span>
		</div>
																	
		
			
			
			
		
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

<?php

//include('./features.php');

//include('./testimonials.php');

//include('./partners.php');

include('./assistance.php');

include('./map.php');

include('./footer.php');

?>