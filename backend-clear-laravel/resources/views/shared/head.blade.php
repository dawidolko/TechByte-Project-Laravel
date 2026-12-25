<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $pageTitle }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <script defer src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <meta
      name="description"
      content="Discover the future of technology with TechByte, your ultimate online destination for cutting-edge computer components, laptops, and gaming gear. Experience unparalleled quality, competitive prices, and exceptional customer service. Shop now to elevate your tech game!" />
    <meta
      name="keywords"
      content="Computer, project, database, backend,
    studies, store, TechByte" />
    <meta name="author" content="TechByte" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="TechByte" />
    <meta property="og:title" content="{{ $pageTitle }}" />
    <meta property="og:description" content="Computers, laptops and components in the TechByte demo shop, with a cart and an admin panel." />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('og-image.jpg') }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="The home page of the TechByte shop: a banner with gaming computers under the search and the menu" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="copyright" content="TechByte" />

    <!--
    - favicon
    -->
    <link
      rel="shortcut icon"
      href="{{ asset('storage/img/logo/Logo2.webp') }}"
      type="image/x-icon" />

    <!--
    - google font link
    -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
      rel="stylesheet" />
    <script src="/a11y/a11y-panel.js" data-accent="#1d4ed8" defer></script>
  </head>