<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
body{font-family:'Inter',system-ui,-apple-system,'Segoe UI',sans-serif}
h1,h2,h3,h4,h5,h6,.font-heading{font-family:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',sans-serif}
</style>
<title>@yield('title') - SAMBEN</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-samben.svg') }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','system-ui','sans-serif'],heading:['"Plus Jakarta Sans"','sans-serif']},
colors:{samben:{green:'#103F36',greenHover:'#0B2E27',teal:'#168C87',tealDark:'#11726E',orange:'#F28A45',orangeHover:'#E07732',tint:'#F6F9F8',tealBg:'#EFF7F6',orangeBg:'#FFF8F3'}},
boxShadow:{card:'0 4px 20px -2px rgba(16,63,54,.05)'}}}};
</script>
</head>
<body class="font-sans text-samben-green bg-samben-tint antialiased">
@php
  $on  = 'bg-samben-tealBg text-samben-tealDark';
  $off = 'hover:bg-samben-tint';
@endphp
<x-navbar />
<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">@yield('content')</main>
</body>
</html>
