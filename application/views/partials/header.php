<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo isset($title) ? $title . ' | ' : ''; ?>Executive Architect</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Manrope:wght@600;700;800;900&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
          tailwind.config = {
            darkMode: "class",
            theme: {
              extend: {
                "colors": {
                        "surface-container": "#e8eff3",
                        "on-tertiary-fixed-variant": "#5b5672",
                        "on-primary-fixed-variant": "#0050d4",
                        "surface-dim": "#cfdce3",
                        "on-surface-variant": "#566166",
                        "tertiary-container": "#e3dbfd",
                        "surface-container-highest": "#d9e4ea",
                        "inverse-on-surface": "#9a9d9f",
                        "on-tertiary": "#fcf7ff",
                        "on-secondary-container": "#435368",
                        "secondary-fixed-dim": "#c5d6f0",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed": "#3e3a54",
                        "outline-variant": "#a9b4b9",
                        "primary-container": "#dbe1ff",
                        "on-background": "#2a3439",
                        "surface-variant": "#d9e4ea",
                        "secondary-container": "#d3e4fe",
                        "secondary": "#506076",
                        "surface-container-high": "#e1e9ee",
                        "surface-bright": "#f7f9fb",
                        "surface-container-low": "#f0f4f7",
                        "background": "#f7f9fb",
                        "primary-dim": "#0048c1",
                        "inverse-surface": "#0b0f10",
                        "on-surface": "#2a3439",
                        "surface": "#f7f9fb",
                        "surface-tint": "#0053db",
                        "tertiary": "#605c78",
                        "tertiary-dim": "#54506b",
                        "on-secondary-fixed-variant": "#4d5d73",
                        "error-dim": "#4e0309",
                        "on-primary": "#f8f7ff",
                        "tertiary-fixed-dim": "#d4cdee",
                        "on-tertiary-container": "#514d68",
                        "secondary-dim": "#44546a",
                        "on-error-container": "#752121",
                        "inverse-primary": "#618bff",
                        "on-primary-container": "#0048bf",
                        "error": "#9f403d",
                        "primary": "#0053db",
                        "secondary-fixed": "#d3e4fe",
                        "primary-fixed-dim": "#c7d3ff",
                        "error-container": "#fe8983",
                        "tertiary-fixed": "#e3dbfd",
                        "on-error": "#fff7f6",
                        "on-primary-fixed": "#003798",
                        "primary-fixed": "#dbe1ff",
                        "on-secondary-fixed": "#314055",
                        "on-secondary": "#f7f9ff",
                        "outline": "#717c82"
                },
                "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                },
                "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                }
              },
            },
          }
        </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
            vertical-align: middle;
        }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-manrope, .brand-logo, .brand-font { font-family: 'Manrope', sans-serif; }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d9e4ea;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a9b4b9;
        }
        .tree-indent { padding-left: 48px; }
        .glass-sidebar { backdrop-filter: blur(20px); }
    </style>
</head>
<body class="bg-surface text-on-surface flex min-h-screen">
