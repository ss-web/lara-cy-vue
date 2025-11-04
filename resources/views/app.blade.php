<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Tasks Admin</title>
		@vite(['resources/css/app.css','resources/js/app.js'])
		<style>
			body {
				font-family:
					system-ui,
					-apple-system,
					Segoe UI,
					Roboto,
					Ubuntu,
					Cantarell,
					'Helvetica Neue',
					Arial;
			}
		</style>
		<meta name="csrf-token" content="{{ csrf_token() }}" />
		@if(auth()->check())
		<meta
			name="api-token"
			content="{{ optional(request()->user())->currentAccessToken()?->plainTextToken }}"
		/>
		@endif
	</head>
	<body>
		<div id="app"></div>
	</body>
</html>
