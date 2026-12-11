<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ config('app.name') }}</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: .5rem .75rem; text-align: left; }
        th { background: #f4f4f4; }
        form div { margin-bottom: 1rem; }
        input { padding: .4rem .6rem; border: 1px solid #ccc; border-radius: 4px; }
        .error { background: #f9bcbc; border: solid 1px #ff5c5c; border-radius: 4px; color: #b00020; font-size: .875rem; padding: .6rem .9rem; margin-top: .25rem; }
        .alert { background: #e8f5e9; border: 1px solid #a5d6a7; padding: .6rem .9rem; margin-bottom: 1rem; border-radius: 4px; }
        .inline {display: inline;}
    </style>
</head>
<body>
    @yield('content')
</body>
</html>