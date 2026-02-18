 <div class="app-sidebar-menu">
<div class="h-100" data-simplebar>

<!--- Sidemenu -->
<div id="sidebar-menu">

    <div class="logo-box">
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('backend/assets/images/logo-light.png') }}" alt="" height="24">
            </span>
        </a>
        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('backend/assets/images/logo-dark.png') }}" alt="" height="24">
            </span>
        </a>
    </div>

    <ul id="side-menu">

        <li class="menu-title">Menu</li>

       <li>
            <a href="{{ route('dashboard') }}" class="tp-link">
               <i data-feather="home"></i>
                <span> Dashboard </span>
            </a>
        </li>


    

        <!-- <li>
            <a href="landing.html" target="_blank">
                <i data-feather="globe"></i>
                <span> Landing </span>
            </a>
        </li> -->

        <li class="menu-title">Website CMS</li>

        <li>
            <a href="#cmsServices" data-bs-toggle="collapse">
                <i data-feather="briefcase"></i>
                <span> Services </span>
                <span class="menu-arrow"></span>
            </a>
            <div class="collapse" id="cmsServices">
                <ul class="nav-second-level">
                    <li>
                        <a href="{{ route('cms.services.index') }}" class="tp-link">All Services</a>
                    </li>
                    <li>
                        <a href="{{ route('cms.services.create') }}" class="tp-link">Add Service</a>
                    </li>
                </ul>
            </div>
        </li>

        <li>
            <a href="#cmsProducts" data-bs-toggle="collapse">
                <i data-feather="package"></i>
                <span> Products </span>
                <span class="menu-arrow"></span>
            </a>
            <div class="collapse" id="cmsProducts">
                <ul class="nav-second-level">
                    <li>
                        <a href="{{ route('cms.products.index') }}" class="tp-link">All Products</a>
                    </li>
                    <li>
                        <a href="{{ route('cms.products.create') }}" class="tp-link">Add Product</a>
                    </li>
                </ul>
            </div>
        </li>

        <li>
            <a href="#cmsIndustries" data-bs-toggle="collapse">
                <i data-feather="layers"></i>
                <span> Industries </span>
                <span class="menu-arrow"></span>
            </a>
            <div class="collapse" id="cmsIndustries">
                <ul class="nav-second-level">
                    <li>
                        <a href="{{ route('cms.industries.index') }}" class="tp-link">All Industries</a>
                    </li>
                    <li>
                        <a href="{{ route('cms.industries.create') }}" class="tp-link">Add Industry</a>
                    </li>
                </ul>
            </div>
        </li>

        <li>
            <a href="#cmsCaseStudies" data-bs-toggle="collapse">
                <i data-feather="book-open"></i>
                <span> Case Studies </span>
                <span class="menu-arrow"></span>
            </a>
            <div class="collapse" id="cmsCaseStudies">
                <ul class="nav-second-level">
                    <li>
                        <a href="{{ route('cms.case-studies.index') }}" class="tp-link">All Case Studies</a>
                    </li>
                    <li>
                        <a href="{{ route('cms.case-studies.create') }}" class="tp-link">Add Case Study</a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="menu-title">Site Settings</li>

        <li>
            <a href="#siteSettings" data-bs-toggle="collapse">
                <i data-feather="settings"></i>
                <span> General Settings </span>
                <span class="menu-arrow"></span>
            </a>
            <div class="collapse" id="siteSettings">
                <ul class="nav-second-level">
                    <li>
                        <a href="{{ route('site.setting') }}" class="tp-link">Site Settings</a>
                    </li>
                    <li>
                        <a href="{{ route('about.page') }}" class="tp-link">About Page</a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="menu-title">Communication</li>

        <li>
            <a href="{{ route('contact.message') }}" class="tp-link">
                <i data-feather="mail"></i>
                <span> Contact Messages </span>
            </a>
        </li>

    </ul>

</div>
<!-- End Sidebar -->

<div class="clearfix"></div>

</div>
</div>