<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Health Force</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        .txt-color {
            color: #194738;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        @keyframes spin-slow {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .spin1 {
            animation: spin-slow 3s linear infinite;
            overflow: hidden;
        }

        .spin2 {
            animation: spin-slow 5s linear infinite;
            overflow: hidden;
        }

        .spin3 {
            animation: spin-slow 7s linear infinite;
            overflow: hidden;
        }

        @keyframes waveMove {
            0% {
                d: path("M0,224L60,218.7C120,213,240,203,360,176C480,149,600,107,720,117.3C840,128,960,192,1080,197.3C1200,203,1320,149,1380,122.7L1440,96V320H0Z");
            }

            50% {
                d: path("M0,200L60,190C120,180,240,150,360,140C480,130,600,120,720,140C840,160,960,210,1080,220C1200,230,1320,180,1380,150L1440,120V320H0Z");
            }

            100% {
                d: path("M0,224L60,218.7C120,213,240,203,360,176C480,149,600,107,720,117.3C840,128,960,192,1080,197.3C1200,203,1320,149,1380,122.7L1440,96V320H0Z");
            }
        }

        .wave {
            animation: waveMove 6s ease-in-out infinite;
        }
    </style>
</head>

<body>
    @yield('content')
</body>

</html>
