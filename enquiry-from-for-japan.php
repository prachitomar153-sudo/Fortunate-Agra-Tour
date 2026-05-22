<?php
 
 //$paypal_url = 'https://www.sandbox.paypal.com/cgi-bin/webscr'; 
 $paypal_url = 'https://www.paypal.com/';
 $paypal_email = ''; 

 $bid = mt_rand(); 

?>


<form action="tours-mailer.php" method="post" enctype="multipart/form-data">
 
<input type="text" name="honeypot" value="" style="display:none;">

						<input type="hidden" name="plink" value="<?=$tourlink?>">
						<input type="hidden" name="package" value="<?=$title?>">

						<div class="card">
							<div id="priceTag" class="card-header">
								<h3 class="card-title">このツアーについてお問い合わせ</h3>
							</div>
							
							<div class="travel-form-container">
							
							<div class="travel-form-group">
                <label for="name" class="travel-form-label">お名前</label>
                <input type="text" id="name" name="name" class="travel-form-input" required>
            </div>
            <div class="travel-form-group">
                <label for="phone" class="travel-form-label">電話番号</label>
                <input type="tel" id="phone" name="phone" class="travel-form-input travel-form-phone" required>
            </div>
            <div class="travel-form-group">
                <label for="email" class="travel-form-label">メールアドレス</label>
                <input type="email" id="email" name="email" class="travel-form-input" required>
            </div>
            <div class="travel-form-group">
                <label for="adults" class="travel-form-label">大人の人数</label>
                <input type="number" id="adults" name="adults" class="travel-form-input" required>
            </div>
            <div class="travel-form-group">
                <label for="children" class="travel-form-label">子どもの人数</label>
                <input type="number" id="children" name="children" class="travel-form-input" required>
            </div>
            <div class="travel-form-group">
                <label for="arrival" class="travel-form-label">到着日</label>
                <input type="data" id="arrival" name="arrival" class="travel-form-input" autocomplete="off" required>
            </div>
            <div class="travel-form-group">
                <label for="days" class="travel-form-label">日数</label>
                <input type="number" id="days" name="days" class="travel-form-input" required>
            </div>
            <div class="travel-form-group">
                <label for="language" class="travel-form-label">ガイドの言語</label>
                <select id="language" name="language" class="travel-form-select" required>
                    <option value="">言語を選択</option>
                    <option value="Arabic">アラビア語</option>
                  <option value="English">英語</option>
                  <option value="German">ドイツ語</option>
                  <option value="Japanese">日本語</option>
                  <option value="Spanish">スペイン語</option>
                  <option value="French">フランス語</option>
                  <option value="Russian">ロシア語</option>
                  <option value="Italian">イタリア語</option>
                </select>
            </div>
            <div class="travel-form-group">
             <label for="country" class="travel-form-label">Country</label>
             <select name="country" class="travel-form-select" required>
    <option value="United States">United States</option>
    <option value="Afghanistan">Afghanistan</option>
    <option value="Albania">Albania</option>
    <option value="Algeria">Algeria</option>
    <option value="American Samoa">American Samoa</option>
    <option value="Andorra">Andorra</option>
    <option value="Angola">Angola</option>
    <option value="Anguilla">Anguilla</option>
    <option value="Antartica">Antarctica</option>
    <option value="Antigua and Barbuda">Antigua and Barbuda</option>
    <option value="Argentina">Argentina</option>
    <option value="Armenia">Armenia</option>
    <option value="Aruba">Aruba</option>
    <option value="Australia">Australia</option>
    <option value="Austria">Austria</option>
    <option value="Azerbaijan">Azerbaijan</option>
    <option value="Bahamas">Bahamas</option>
    <option value="Bahrain">Bahrain</option>
    <option value="Bangladesh">Bangladesh</option>
    <option value="Barbados">Barbados</option>
    <option value="Belarus">Belarus</option>
    <option value="Belgium">Belgium</option>
    <option value="Belize">Belize</option>
    <option value="Benin">Benin</option>
    <option value="Bermuda">Bermuda</option>
    <option value="Bhutan">Bhutan</option>
    <option value="Bolivia">Bolivia</option>
    <option value="Bosnia and Herzegowina">Bosnia and Herzegowina</option>
    <option value="Botswana">Botswana</option>
    <option value="Bouvet Island">Bouvet Island</option>
    <option value="Brazil">Brazil</option>
    <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
    <option value="Brunei Darussalam">Brunei Darussalam</option>
    <option value="Bulgaria">Bulgaria</option>
    <option value="Burkina Faso">Burkina Faso</option>
    <option value="Burundi">Burundi</option>
    <option value="Cambodia">Cambodia</option>
    <option value="Cameroon">Cameroon</option>
    <option value="Canada">Canada</option>
    <option value="Cape Verde">Cape Verde</option>
    <option value="Cayman Islands">Cayman Islands</option>
    <option value="Central African Republic">Central African Republic</option>
    <option value="Chad">Chad</option>
    <option value="Chile">Chile</option>
    <option value="China">China</option>
    <option value="Christmas Island">Christmas Island</option>
    <option value="Cocos Islands">Cocos (Keeling) Islands</option>
    <option value="Colombia">Colombia</option>
    <option value="Comoros">Comoros</option>
    <option value="Congo">Congo</option>
    <option value="Congo">Congo, the Democratic Republic of the</option>
    <option value="Cook Islands">Cook Islands</option>
    <option value="Costa Rica">Costa Rica</option>
    <option value="Cota D'Ivoire">Cote d'Ivoire</option>
    <option value="Croatia">Croatia (Hrvatska)</option>
    <option value="Cuba">Cuba</option>
    <option value="Cyprus">Cyprus</option>
    <option value="Czech Republic">Czech Republic</option>
    <option value="Denmark">Denmark</option>
    <option value="Djibouti">Djibouti</option>
    <option value="Dominica">Dominica</option>
    <option value="Dominican Republic">Dominican Republic</option>
    <option value="East Timor">East Timor</option>
    <option value="Ecuador">Ecuador</option>
    <option value="Egypt">Egypt</option>
    <option value="El Salvador">El Salvador</option>
    <option value="Equatorial Guinea">Equatorial Guinea</option>
    <option value="Eritrea">Eritrea</option>
    <option value="Estonia">Estonia</option>
    <option value="Ethiopia">Ethiopia</option>
    <option value="Falkland Islands">Falkland Islands (Malvinas)</option>
    <option value="Faroe Islands">Faroe Islands</option>
    <option value="Fiji">Fiji</option>
    <option value="Finland">Finland</option>
    <option value="France">France</option>
    <option value="France Metropolitan">France, Metropolitan</option>
    <option value="French Guiana">French Guiana</option>
    <option value="French Polynesia">French Polynesia</option>
    <option value="French Southern Territories">French Southern Territories</option>
    <option value="Gabon">Gabon</option>
    <option value="Gambia">Gambia</option>
    <option value="Georgia">Georgia</option>
    <option value="Germany">Germany</option>
    <option value="Ghana">Ghana</option>
    <option value="Gibraltar">Gibraltar</option>
    <option value="Greece">Greece</option>
    <option value="Greenland">Greenland</option>
    <option value="Grenada">Grenada</option>
    <option value="Guadeloupe">Guadeloupe</option>
    <option value="Guam">Guam</option>
    <option value="Guatemala">Guatemala</option>
    <option value="Guinea">Guinea</option>
    <option value="Guinea-Bissau">Guinea-Bissau</option>
    <option value="Guyana">Guyana</option>
    <option value="Haiti">Haiti</option>
    <option value="Heard and McDonald Islands">Heard and Mc Donald Islands</option>
    <option value="Holy See">Holy See (Vatican City State)</option>
    <option value="Honduras">Honduras</option>
    <option value="Hong Kong">Hong Kong</option>
    <option value="Hungary">Hungary</option>
    <option value="Iceland">Iceland</option>
    <option value="India">India</option>
    <option value="Indonesia">Indonesia</option>
    <option value="Iran">Iran (Islamic Republic of)</option>
    <option value="Iraq">Iraq</option>
    <option value="Ireland">Ireland</option>
    <option value="Israel">Israel</option>
    <option value="Italy">Italy</option>
    <option value="Jamaica">Jamaica</option>
    <option value="Japan">Japan</option>
    <option value="Jordan">Jordan</option>
    <option value="Kazakhstan">Kazakhstan</option>
    <option value="Kenya">Kenya</option>
    <option value="Kiribati">Kiribati</option>
    <option value="Democratic People's Republic of Korea">Korea, Democratic People's Republic of</option>
    <option value="Korea">Korea, Republic of</option>
    <option value="Kuwait">Kuwait</option>
    <option value="Kyrgyzstan">Kyrgyzstan</option>
    <option value="Lao">Lao People's Democratic Republic</option>
    <option value="Latvia">Latvia</option>
    <option value="Lebanon">Lebanon</option>
    <option value="Lesotho">Lesotho</option>
    <option value="Liberia">Liberia</option>
    <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
    <option value="Liechtenstein">Liechtenstein</option>
    <option value="Lithuania">Lithuania</option>
    <option value="Luxembourg">Luxembourg</option>
    <option value="Macau">Macau</option>
    <option value="Macedonia">Macedonia, The Former Yugoslav Republic of</option>
    <option value="Madagascar">Madagascar</option>
    <option value="Malawi">Malawi</option>
    <option value="Malaysia">Malaysia</option>
    <option value="Maldives">Maldives</option>
    <option value="Mali">Mali</option>
    <option value="Malta">Malta</option>
    <option value="Marshall Islands">Marshall Islands</option>
    <option value="Martinique">Martinique</option>
    <option value="Mauritania">Mauritania</option>
    <option value="Mauritius">Mauritius</option>
    <option value="Mayotte">Mayotte</option>
    <option value="Mexico">Mexico</option>
    <option value="Micronesia">Micronesia, Federated States of</option>
    <option value="Moldova">Moldova, Republic of</option>
    <option value="Monaco">Monaco</option>
    <option value="Mongolia">Mongolia</option>
    <option value="Montserrat">Montserrat</option>
    <option value="Morocco">Morocco</option>
    <option value="Mozambique">Mozambique</option>
    <option value="Myanmar">Myanmar</option>
    <option value="Namibia">Namibia</option>
    <option value="Nauru">Nauru</option>
    <option value="Nepal">Nepal</option>
    <option value="Netherlands">Netherlands</option>
    <option value="Netherlands Antilles">Netherlands Antilles</option>
    <option value="New Caledonia">New Caledonia</option>
    <option value="New Zealand">New Zealand</option>
    <option value="Nicaragua">Nicaragua</option>
    <option value="Niger">Niger</option>
    <option value="Nigeria">Nigeria</option>
    <option value="Niue">Niue</option>
    <option value="Norfolk Island">Norfolk Island</option>
    <option value="Northern Mariana Islands">Northern Mariana Islands</option>
    <option value="Norway">Norway</option>
    <option value="Oman">Oman</option>
    <option value="Pakistan">Pakistan</option>
    <option value="Palau">Palau</option>
    <option value="Panama">Panama</option>
    <option value="Papua New Guinea">Papua New Guinea</option>
    <option value="Paraguay">Paraguay</option>
    <option value="Peru">Peru</option>
    <option value="Philippines">Philippines</option>
    <option value="Pitcairn">Pitcairn</option>
    <option value="Poland">Poland</option>
    <option value="Portugal">Portugal</option>
    <option value="Puerto Rico">Puerto Rico</option>
    <option value="Qatar">Qatar</option>
    <option value="Reunion">Reunion</option>
    <option value="Romania">Romania</option>
    <option value="Russia">Russian Federation</option>
    <option value="Rwanda">Rwanda</option>
    <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option> 
    <option value="Saint Lucia">Saint LUCIA</option>
    <option value="Saint Vincent">Saint Vincent and the Grenadines</option>
    <option value="Samoa">Samoa</option>
    <option value="San Marino">San Marino</option>
    <option value="Sao Tome and Principe">Sao Tome and Principe</option> 
    <option value="Saudi Arabia">Saudi Arabia</option>
    <option value="Senegal">Senegal</option>
    <option value="Seychelles">Seychelles</option>
    <option value="Sierra">Sierra Leone</option>
    <option value="Singapore">Singapore</option>
    <option value="Slovakia">Slovakia (Slovak Republic)</option>
    <option value="Slovenia">Slovenia</option>
    <option value="Solomon Islands">Solomon Islands</option>
    <option value="Somalia">Somalia</option>
    <option value="South Africa">South Africa</option>
    <option value="South Georgia">South Georgia and the South Sandwich Islands</option>
    <option value="Span">Spain</option>
    <option value="Sri Lanka">Sri Lanka</option>
    <option value="St. Helena">St. Helena</option>
    <option value="St. Pierre and Miguelon">St. Pierre and Miquelon</option>
    <option value="Sudan">Sudan</option>
    <option value="Suriname">Suriname</option>
    <option value="Svalbard">Svalbard and Jan Mayen Islands</option>
    <option value="Swaziland">Swaziland</option>
    <option value="Sweden">Sweden</option>
    <option value="Switzerland">Switzerland</option>
    <option value="Syria">Syrian Arab Republic</option>
    <option value="Taiwan">Taiwan, Province of China</option>
    <option value="Tajikistan">Tajikistan</option>
    <option value="Tanzania">Tanzania, United Republic of</option>
    <option value="Thailand">Thailand</option>
    <option value="Togo">Togo</option>
    <option value="Tokelau">Tokelau</option>
    <option value="Tonga">Tonga</option>
    <option value="Trinidad and Tobago">Trinidad and Tobago</option>
    <option value="Tunisia">Tunisia</option>
    <option value="Turkey">Turkey</option>
    <option value="Turkmenistan">Turkmenistan</option>
    <option value="Turks and Caicos">Turks and Caicos Islands</option>
    <option value="Tuvalu">Tuvalu</option>
    <option value="Uganda">Uganda</option>
    <option value="Ukraine">Ukraine</option>
    <option value="United Arab Emirates">United Arab Emirates</option>
    <option value="United Kingdom">United Kingdom</option>
    <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
    <option value="Uruguay">Uruguay</option>
    <option value="Uzbekistan">Uzbekistan</option>
    <option value="Vanuatu">Vanuatu</option>
    <option value="Venezuela">Venezuela</option>
    <option value="Vietnam">Viet Nam</option>
    <option value="Virgin Islands (British)">Virgin Islands (British)</option>
    <option value="Virgin Islands (U.S)">Virgin Islands (U.S.)</option>
    <option value="Wallis and Futana Islands">Wallis and Futuna Islands</option>
    <option value="Western Sahara">Western Sahara</option>
    <option value="Yemen">Yemen</option>
    <option value="Serbia">Serbia</option>
    <option value="Zambia">Zambia</option>
    <option value="Zimbabwe">Zimbabwe</option>
</select>
		   </div>
            <div class="travel-form-group">
                <label for="message" class="travel-form-label">メッセージ</label>
                <textarea id="message" name="message" class="travel-form-textarea"></textarea>
            </div>
            <button type="submit" class="travel-form-button">送信</button>
							
							</div>	
							<div class="card-body">
								
								<div class="card">
								<div class="card-body text-center p-7">
									<img src="./assets/images/pattern/success.png" alt="" class="alert-absoluet-background">
									<i class="fa fa-whatsapp text-success fs-100"></i>
									<h2 class="mt-5 font-weight-bold mb-2">旅程をカスタマイズ</h2>
									<p class="fs-18 text-muted mb-0">無料サポート！</p>
								</div>
								<div class="card-footer text-center">
									<a href="https://wa.me/918077959277?text=Hi, I need help regarding Booking" class="btn btn-success btn-pill px-6"><i class="fa fa-whatsapp me-2 fs-20"></i> +91 8077959277 </a> 
								</div>
							</div> 
								
							</div>
 
						</div>
	
	
</form>

	                    <div class="card">
							<div class="card-header">
								<h3 class="card-title">オンラインで支払いして予約確定</h3>
							</div>
                          <div class="card-header"> 
								<p class="mb-0">予約サポートと相談のうえ、予約確定のために50％から100％までの前払いが可能です。.</p>
							</div>
		
<div class="box">
<!--  <span class="paypal-logo">
    <i>Pay</i><i>Pal</i>
  </span>
  
  <br />-->
	
  <form class="w-100-40" action="<?php echo $paypal_url; ?>" method="post" enctype="multipart/form-data">
					<!-- Paypal business test account email id so that you can collect the payments. -->
					<input type="hidden" name="business" value="<?php echo $paypal_email; ?>">			
					<!-- Buy Now button. -->
					<input type="hidden" name="cmd" value="_xclick">			
					<!-- Details about the item that buyers will purchase. -->
					<input type="hidden" name="item_name" value="<?=$title?>">
					<input type="hidden" name="item_number" value="<?=$bid;?>"> 
	  
	                <input class="form-control mb-4 mt-4" type="number" name="amount" placeholder="Amount (US$)" required>
	  
					<input type="hidden" name="currency_code" value="USD">
	  
					<input type='hidden' name='cancel_return' value='https://fortunateagratours.com/thanks.php?mode=online&package=<?=$title;?>&status=cancel'>
					<input type='hidden' name='return' value='https://fortunateagratours.com/thanks.php?mode=online&package=<?=$title;?>&status=success'> 
					
	  <!--<input type="submit" value="Pay with Paypal" class="btn" fdprocessedid="l6bzg">--> 
	  
  <button class="paypal-button mb-5" fdprocessedid="l6bzg"s>
    <span class="paypal-button-title">
      Book now with
    </span>
    <span class="paypal-logo">
      <i>Pay</i><i>Pal</i>
    </span>
  </button>
	  
  </form>
	
</div>

						</div>
	
	                    <div class="card">
							<div class="card-header">
								<h3 class="card-title">予約のメリット</h3>
							</div>
							<div class="item-card2-desc d-inline-flex mt-0 mb-2">
<ul class="list-unstyled widget-spec w-100">
	<li class="m-0"><a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fe fe-users me-1 d-inline-block"></i> 列に並ばず入場</a> </li>

	<li class="m-0"><a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fa fa-usd me-1 d-inline-block"></i> 無料キャンセル</a> </li>

	<li class="m-0"><a href="javascript:void(0)" class="mt-1 mb-0 me-3 pe-3 text-dark">
		<i class="fe fe-clock me-1 d-inline-block"></i> 24時間365日サポート</a> </li>
</ul>
    </div>
						</div>

						
<div class="sticky-bar">
      <button id='availabilityBtn'>Enquire Now</button>  <span class="price">$<?=$price?>.00 <small>Per Adult</small></span>
    </div>
					
