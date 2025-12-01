<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!--CDN para graficar
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->

        <!-- Styles -->
        <style>
           body{
            display: grid;
            text-align: center;
            align-items: center;
            height: 40px;
            background: #f4f4f4;
            width:10%;
           }
           .mostrargrafico{
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-gap: 25px;
            gap:20px;
            width: 50%;
            margin: auto;
            max-width: 1000px;

           }
           canvas{
            width: 100%;
            height: 200px;
            background: white;
            border-radius: 10px;
            padding: 12px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 2);
           }
        @media(max-width:900px){
          .mostrargrafico{
            width:95%;
            grid-template-columns:repeat(2,1fr); 
          }  
        }
        @media(max-width:600px){
            body{
                width:100%;
            }
            .mostrargrafico{
                width:80%;
                grid-template-columns:1fr; 
            }
            canvas{
                height: 300px;
            }
        }
        </style>

    </head>
    <body>

        <div class="mostrargrafico">
            <canvas id="grafico"></canvas>
            <canvas id="grafico1"></canvas>
            <canvas id="grafico2"></canvas>
            <canvas id="grafico3"></canvas>
        </div>

        <script src="{{asset('js/chart.min.js')}}"></script>


        <script>
            let datos = @json($datos);
            let etiquetas = datos.map((_, i) => "Valor " + (i + 1));
            //Grafico 1    
            const chartBar = new Chart(document.getElementById('grafico'),{
                type:'bar',
                data:{
                    labels:etiquetas,
                    datasets:[{
                        label:'Sensor 1',
                        data:datos,
                        borderWidth:2
                    }]
                },
                options:{response:false}
            });
            //Grafico 2    
            const chartLine = new Chart(document.getElementById('grafico1'),{
                type:'line',
                data:{
                    labels:etiquetas,
                    datasets:[{
                        label:'Sensor 2',
                        data:datos,
                        borderWidth:2
                    }]
                },
                options:{response:false}
            });
            //Grafico 3
            const chartpie = new Chart(document.getElementById('grafico2'),{
                type:'pie',
                data:{
                    datasets:[{
                        data:datos,
                    }]
                },
                options:{response:false}
            });
            //Grafico 4
            const chartDona = new Chart(document.getElementById('grafico3'),{
                type:'doughnut',
                data:{
                    datasets:[{
                        data:datos,
                    }]
                },
                options:{response:false}
            });
            setInterval(async() => {
                try{
                    const resp = await fetch("/");
                    const html = await resp.text();
                    const match = html.match(/\[(.*?)\]/);
                    if(!match) return;//si no encuentra el match regresa nada
                    let nuevodato = JSON.parse("["+match[1] +"]");
                    console.log(nuevodato);
                    let nuevolabels = nuevodato.map((_,i) => "Dato" + (i + 1));
                    //grafico 1
                    chartBar.data.labels = nuevolabels
                    chartBar.data.datasets[0].data = nuevodato;
                    chartBar.update();
                    //grafico 2
                    chartLine.data.labels = nuevolabels
                    chartLine.data.datasets[0].data = nuevodato;
                    chartLine.update();
                    //Grafico 3
                    chartpie.data.datasets[0].data = nuevodato;
                    chartpie.update();
                    //Grafico 4
                    chartDona.data.datasets[0].data = nuevodato;
                    chartDona.update();
                    }catch(error){
                        console.log("Error",error);
                }
            }, 3000);
            </script>
    </body>
</html>

