    <div class="wrapper_pro ">
        <div id="info-product" class="row row-pro wrapper_pro_dt active">
            <div class="content-height">
                                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-heading0">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse0" aria-expanded="false" aria-controls="panelsStayOpen-collapse0">
                                <span> <img src="assets/images/check.png" alt=""> GIAO HÀNG CÓ TỐN PHÍ KHÔNG</span>
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapse0" class="accordion-collapse collapse " aria-labelledby="panelsStayOpen-heading0">
                            <div class="accordion-body">
                                                            </div>
                        </div>
                    </div>
                                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-heading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse1" aria-expanded="false" aria-controls="panelsStayOpen-collapse1">
                                <span> <img src="assets/images/check.png" alt=""> CÔNG TY GIAO HÀNG Ở ĐÂU</span>
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapse1" class="accordion-collapse collapse " aria-labelledby="panelsStayOpen-heading1">
                            <div class="accordion-body">
                                                            </div>
                        </div>
                    </div>
                                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse2" aria-expanded="false" aria-controls="panelsStayOpen-collapse2">
                                <span> <img src="assets/images/check.png" alt=""> SHIGERUMIENNAM SẼ BẢO HÀNH SẢN PHẨM CHÚNG TÔI NHƯ THẾ NÀO</span>
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapse2" class="accordion-collapse collapse " aria-labelledby="panelsStayOpen-heading2">
                            <div class="accordion-body">
                                                            </div>
                        </div>
                    </div>
                                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse3" aria-expanded="false" aria-controls="panelsStayOpen-collapse3">
                                <span> <img src="assets/images/check.png" alt=""> SẢN PHẨM CÓ THIẾT KẾ HAY KHÔNG</span>
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapse3" class="accordion-collapse collapse " aria-labelledby="panelsStayOpen-heading3">
                            <div class="accordion-body">
                                <p>VÌ SAO CHỌN SẢN PHẨM</p>
                            </div>
                        </div>
                    </div>
                            </div>
        </div>
                    <div class="toggle_btn view-cauhoi active">
                <p class="toggle_text"><span>Xem Thêm Câu Hỏi</span> </p>
                <span> <i class="fas fa-chevron-double-up"></i></span>
            </div>
            </div>
<script type="text/javascript">
    $(".toggle_btn").click(function(e) {
        $this = $(this);
        $this = $this.toggleClass("active");
        if ($this.hasClass("active")) {
            $(".toggle_text").text("Xem Thêm Câu Hỏi");
        } else {
            $(".toggle_text").text("Thu Gọn");
        }

        var heightDiv =
            $(".wrapper_pro_dt").find(".content-height").height() + 60;

        $(".wrapper_pro_dt").toggleClass("active");
        if ($(".wrapper_pro_dt").hasClass("active")) {
            $(".wrapper_pro_dt").css({
                height: "220px"
            });

            $("html,body").animate({
                    scrollTop: $("#info-product").offset().top - 215,
                },
                "0"
            );
            setTimeout(function() {
                $(".wrapper_pro .wrapper_pro_dt ").addClass("active");
            }, 400);
        } else {
            $(".wrapper_pro_dt").css({
                height: heightDiv
            });
        }
    });
</script>

