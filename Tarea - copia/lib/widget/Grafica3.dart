import 'package:flutter/material.dart';
import 'dart:convert';
import 'dart:async';
import 'package:http/http.dart' as http;
import 'package:fl_chart/fl_chart.dart';

class Grafica3 extends StatefulWidget{
  const Grafica3({super.key});
  
  @override
  State<StatefulWidget> createState() {
    return Clase();
  }
}
class Clase extends State<Grafica3>{
  List<double> datosGrafica = [];
  bool cargando = true;
  Timer? timer;

  void initState(){
    super.initState();
    obtenerDatos();
    timer = Timer.periodic(const Duration(seconds: 3),(timer)
    {
      obtenerDatos();
    });
  
  }
  @override
  void dispose(){
    timer?.cancel();
    super.dispose();
  }
  Future obtenerDatos() async{
    try{
      final url = Uri.parse("http://192.168.100.73:8000/api/sensores");
      final respuesta = await http.get(url).timeout(const Duration(seconds: 3));
      if(respuesta.statusCode==200){
        final dynamic datos = json.decode(respuesta.body);
        if(datos is List){
          setState(() {
            final todosdatos = datos.map<double>((item){
              if(item is num) return item.toDouble();
              return double.tryParse(item.toString())??0.0; //trata de convertir el dato a String y si no puede lo vuelve a 0.0
            }).toList();
            datosGrafica = todosdatos.length > 10
            ?todosdatos.sublist(todosdatos.length-5)
            :todosdatos;
            cargando = false;
          });
        }
      }
    }catch(e){
      print('Error:$e');
    }
  }
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Graficas',
        style:TextStyle(
          color: Colors.white,
        )
        ),
        backgroundColor: const Color.fromARGB(255, 255, 0, 0),
      ),
      body: cargando
      ?Center(child: CircularProgressIndicator())
      :Padding(padding:EdgeInsets.all(10),
      child: Column(
        children: [
          Card(
            elevation: 15,
            child: Padding(
              padding: EdgeInsets.all(5),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Column(
                    children: [
                      Text("Datos a Graficar"),
                      Text(" ${datosGrafica.length}"
                      ),
                    ],
                  ),
                  SizedBox(width: 8,),
                  Column(
                    children: [
                      Text("Ultimo Dato"),
                      Text("${datosGrafica.isNotEmpty 
                      ? datosGrafica.last.toStringAsFixed(1)
                      :'0'}"),
                    ],
                  ),
                  SizedBox(width: 8,),
                  Column(
                    children: [
                      Text("Primer Dato"),
                      Text("${datosGrafica.isNotEmpty 
                      ? datosGrafica.first.toStringAsFixed(1)
                      :'0'}"),
                    ],
                  ),
                ],
              ),),
          ),
          //debajo del Card
          //Grafico de Pastel
            Expanded(
                child: PieChart(
                  PieChartData(
                    sections: () {
                      if (datosGrafica.isEmpty) return <PieChartSectionData>[];
                      final total = datosGrafica.reduce((a, b) => a + b);
                      return datosGrafica.map<PieChartSectionData>((item) {
                        final valor = item;
                        final porcentaje = total > 0 ? (valor / total) * 100 : 0;

                        return PieChartSectionData(
                          value: valor,
                          color: Colors.blue,
                          title: '${porcentaje.toStringAsFixed(1)}%',
                          radius: 160,
                          titleStyle: const TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.bold,
                            color: Colors.white,
                          ),
                        );
                      }).toList();
                    }(),
                    centerSpaceRadius: 30,
                    sectionsSpace: 2,
                  ),
                ),
              ),
      //Grafico de Dona
      ],
      ),
      )
    );
  }

}