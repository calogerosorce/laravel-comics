<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dc Comics</title>
    @vite(['resources/js/app.js', 'resources/sass/app.scss'])

    <style>
        header {
            display: flex;
            flex-direction: row;
            justify-content: space-around;
            align-items: center;
            min-height: 15vh;

            a {
                color: black !important;
                padding: 57px 15px !important;

                &:hover {
                    color: #0282f9 !important;
                    border-bottom: solid 4px #0282f9 !important;
                }

            }

            .current {
                color: #0282f9 !important;
                border-bottom: solid 4px #0282f9 !important;

                &:active {
                    color: #0282f9 !important;
                    border-bottom: solid 4px #0282f9 !important;
                }
            }

        }

        main {

            z-index: 2;

            .jumb {
                background-image: url("{{ asset('img/jumbotron.jpg')}}");
                min-height: 40vh;
                background-repeat: no-repeat;
                position: relative;
                /* background-position: center top;
                background-size: cover;
                padding: 405px 0; */

                .title {
                    h2 {
                        padding: 5px !important;
                        z-index: 4 !important;
                        position: absolute !important;
                        color: white !important;
                        background-color: #0282f9 !important;
                        bottom: -35px !important;
                        left: 90px !important;
                    }
                }
            }


            .content {
                display: flex;
                flex-direction: column;
                align-items: center;
                background-color: #1d1c1c !important;


                .btn {
                    background-color: #0282f9 !important;
                    color: white !important;
                    margin-bottom: 20px !important;
                }

                .card {
                    background-color: #1d1c1c !important;
                    color: white !important;
                    border: none !important;

                    &:hover {
                        transition: 0.3s !important;
                        transform: scale(1.1) !important;
                        z-index: 1000 !important;
                    }

                    p {
                        text-transform: uppercase !important;
                    }

                    img {
                        /* 
        // Posso utilizzare questo metodo per trasformare l'img quadrati
        width: 100%;
        height: 50%;
        object-fit: cover;
        object-position: 0 10px; */

                        width: 60% !important;
                        height: 100% !important;
                        object-fit: cover !important;
                    }


                }

                h1 {
                    font-size: 35px;
                }



            }

            .content_azzurro {
                padding: 2rem;
                background-color: #0282f9;
                min-height: 20vh;
                text-align: center;
                display: flex;
                align-items: center;
                justify-content: center;

                img {
                    width: 60px;
                    padding-right: 1rem;


                }

                .locator {
                    width: 50px;
                }

                a {
                    text-decoration: none;
                    color: white;
                    padding-right: 3rem;
                }
            }
        }

        footer {
            .all {
                background-image: url(./img/footer-bg.jpg);
                background-repeat: no-repeat;
                background-size: cover;
                min-height: 20vh;
                color: white;
                padding: 0 200px;
                display: flex;
                justify-content: space-between;

                img {
                    z-index: 1;
                }
            }


            .up {
                display: flex;
                flex-direction: row;
                justify-content: start;
            }

            ul {
                padding: 2rem;

                h3 {
                    font-size: 22px;
                }
            }

            a {
                text-decoration: none;
                color: white;
            }

            li {
                list-style: none;
                color: #909190;
                font-size: 18px;
            }

            .low {
                background-color: #303030;
                z-index: 3;
                display: flex;
                justify-content: space-around;
                padding: 40px;

                button {
                    padding: 8px;
                    color: white;
                    border-color: #0282f9;
                    background-color: transparent
                }

                .social {
                    a {
                        padding: 8px;
                    }

                    .follow {
                        color: #0282f9;
                    }
                }
            }
        }
    </style>
</head>

<body>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')


</body>

</html>