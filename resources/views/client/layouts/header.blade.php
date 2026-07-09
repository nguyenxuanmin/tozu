<div class="header">
    <div class="container">
        <div class="header-top">
            <form class="search" action="" method="post">
                <input type="text" id="keyword" placeholder="Tìm sản phẩm..." value="" />
                <i class="fa fa-search"></i>
            </form>
            <div class="logo">
                <a class="logo-head d-inline-block" href="">
                    @if (!empty($company->logo))
                        <img src="{{asset('storage/company/logo/'.$company->logo)}}" alt="{{$company->name}}" title="Logo"/>
                    @else
                        <img src="{{asset('library/admin/AdminLTEFullLogo.png')}}" alt="Logo"  title="Logo"/>
                    @endif
                </a>
            </div>
            <div class="hd-right d-flex align-items-center">
                <div class="nhantuvan">
                    <a target="_blank" href="">
                        Nhận tư vấn
                    </a>
                </div>
                <div class="giohang-head">
                    <a class="cart-fixed2 text-decoration-none d-flex align-items-center" href="gio-hang" title="Giỏ hàng">
                        <img src="{{asset('library/client/gh.png')}}" alt="icon card">
                        <div class="count-cart">
                            Giỏ hàng của bạn <p class="d-block mb-0">" <span>0</span> " Sản phẩm</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>