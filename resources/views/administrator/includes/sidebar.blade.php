<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
   <div class="app-brand demo">
      <a href="{{ route('admin-dashboard') }}" class="app-brand-link">

      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
         <i class="bx bx-chevron-left bx-sm align-middle"></i>
      </a>
   </div>

   <div class="menu-inner-shadow"></div>

   <ul class="menu-inner py-1">
      <!-- Dashboard -->
      <li class="menu-item active">
         <a href="{{ route('admin-dashboard') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Analytics">Dashboard</div>
         </a>
      </li>

      <!-- Layouts -->
      <li class="menu-item">
         <a href="{{ route('website') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-globe"></i>
            <div data-i18n="globe">Visit Site</div>
         </a>
      </li>
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Apparence</span></li>
      <li class="menu-item">
         <a href="{{ route('admin-leads') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-group"></i>
            <div data-i18n="globe">Leads</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-orders') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-shopping-bag"></i>
            <div data-i18n="globe">Orders</div>
         </a>
      </li>

      <li class="menu-item">
         <a href="{{ route('admin-adpages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="globe">Ad Page</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-pages') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-file"></i>
            <div data-i18n="globe">Pages</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-mobile"></i>
            <div data-i18n="Items">Items</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-items') }}" class="menu-link">
                  <div data-i18n="Items">Items</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-categories') }}" class="menu-link">
                  <div data-i18n="Category">Category</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-brands') }}" class="menu-link">
                  <div data-i18n="Brands">Brand</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-series') }}" class="menu-link">
                  <div data-i18n="Series">Series</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-attributes') }}" class="menu-link">
                  <div data-i18n="Attribute">Attribute</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-variations') }}" class="menu-link">
                  <div data-i18n="Variation">Variation</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-box"></i>
            <div data-i18n="Store">Store</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-products') }}" class="menu-link">
                  <div data-i18n="Product">Product</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-box"></i>
            <div data-i18n="Purchase">Purchase</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-devices') }}" class="menu-link">
                  <div data-i18n="Device">Device</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="javascript:void(0)" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-help-circle"></i>
            <div data-i18n="QuestionManager">Question Manager</div>
         </a>
         <ul class="menu-sub">
            <li class="menu-item">
               <a href="{{ route('admin-question-sets') }}" class="menu-link">
                  <div data-i18n="QuestionSets">Question Sets</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-questions') }}" class="menu-link">
                  <div data-i18n="Questions">Questions</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{ route('admin-answers') }}" class="menu-link">
                  <div data-i18n="Answers">Answers</div>
               </a>
            </li>
         </ul>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-media') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-image"></i>
            <div data-i18n="Settings">Media Library</div>
         </a>
      </li>
      <li class="menu-item">
         <a href="{{ route('admin-settings') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-cog"></i>
            <div data-i18n="Settings">Settings</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-custom-fields') ? 'active' : '' }}">
         <a href="{{ route('admin-custom-fields') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-grid-alt"></i>
            <div data-i18n="Custom Fields">Custom Fields</div>
         </a>
      </li>
      <li class="menu-item {{ request()->routeIs('admin-menus') || request()->routeIs('admin-add-menu') || request()->routeIs('admin-view-menu') || request()->routeIs('admin-menu-builder') ? 'active' : '' }}">
         <a href="{{ route('admin-menus') }}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-list-ul"></i>
            <div data-i18n="Menus">Menus</div>
         </a>
      </li>
   </ul>
</aside>
<!-- / Menu -->