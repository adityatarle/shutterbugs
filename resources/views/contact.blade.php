@include('layout.header')

<div class="container">
            <div class="hero">
                <div class="row margin-lg-40b">
                    <div class="col-sm-12 ">
                        <div class="row">
                            <div id="google-map" data-string="We Are There" data-lat="51.5255069" data-lng="-0.0836207" data-zoom="14" data-marker="images/2015/06/map-icon.png"></div>
                            <div class="contact-info">
                                <div class="info-box">
                                    <div class="details">
                                        <h5 class="title">Address</h5>
                                        <h6>Via Cesare Rosaroll, 118</h6>
                                        <h6>80139 Napoli</h6>
                                    </div>
                                </div>
                                <div class="info-box">
                                    <div class="details">
                                        <h5 class="title">Phones</h5><a href="tel:+7895586985">+789 558 69 85</a><a href="tel:+7890235896">+789 023 58 96</a>
                                    </div>
                                </div>
                                <div class="info-box">
                                    <div class="details">
                                        <h5 class="title">Emails</h5>
                                        <a href="#"><span class="__cf_email__"><span class="__cf_email__" data-cfemail="b3ddd2c3dcdfdaf3daddd5dc9dd0dcde">[email&#160;protected]</span></span></a>
                                        <a href="#"><span class="__cf_email__"><span class="__cf_email__" data-cfemail="b0c3c5c0c0dfc2c4f0ded1c0dfdcd99ed3dfdd">[email&#160;protected]</span></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 ">
                        <div role="form" class="wpcf7" lang="en-US" dir="ltr">
                            <div class="screen-reader-response"></div>
                            <form action="https://napoli-html.foxthemes.me/mail.php" method="post" class="wpcf7-form js-contact-form">
                                <div class="row">
                                    <div class="contact-form container-fluid no-padd-md">
                                        <div id="contact">
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <h2 class="title">Say hello</h2>
                                                    <div class="contact-message"></div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-12 col-md-4">
                                                    <span class="wpcf7-form-control-wrap">
												<input type="text" name="fields[name]" value="" size="40" id="name" required aria-invalid="false" placeholder="Name"/>
											</span>
                                                </div>
                                                <div class="col-xs-12 col-md-4">
                                                    <span class="wpcf7-form-control-wrap email">
												<input type="email" name="fields[email]" value="" size="40" id="email" required aria-invalid="false" placeholder="Email"/>
											</span>
                                                </div>
                                                <div class="col-xs-12 col-md-4">
                                                    <span class="wpcf7-form-control-wrap">
												<input type="text" name="fields[subject]" value="" size="40" id="subject" required aria-invalid="false" placeholder="Subject"/>
											</span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-12"><span class="wpcf7-form-control-wrap message"><textarea name="fields[text]" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea wpcf7-validates-as-required message" id="message" aria-invalid="false" placeholder="Message" required></textarea></span></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <input type="submit" value="send message" class="wpcf7-form-control wpcf7-submit submit button" id="submit" />
                                                </div>
                                                <div class="col-xs-12">
                                                    <div class="ajax-result">
                                                        <div class="success"></div>
                                                        <div class="error"></div>
                                                    </div>
                                                    <div class="ajax-loader"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDqH-YPOECxBBvFpBoeW3SMsGq2i4lG-kY&amp;"></script>


@include('layout.footer')