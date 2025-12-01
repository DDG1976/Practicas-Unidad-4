import 'package:flutter/material.dart';
//import 'package:prac1_flutter_parc3/widget/Grafica.dart';
import 'package:prac1_flutter_parc3/widget/Grafica1.dart';
import 'package:prac1_flutter_parc3/widget/Grafica2.dart';
import 'package:prac1_flutter_parc3/widget/Grafica3.dart';

class Navbar extends StatefulWidget{
  @override
  State<StatefulWidget> createState() {
  return Barra_Navegacion();
  }
}
class Barra_Navegacion extends State<Navbar>{
  @override
  Widget build(BuildContext context) {
   return Scaffold(
        appBar: AppBar(title: Text("Usando Drawer")),
        body: Container(color: Colors.orange),
        drawer: Drawer(
          child: ListView(
            children: [
              DrawerHeader(
                child: Text('Drawer Header'),
                decoration: BoxDecoration(color: Colors.cyan),
              ),
              ListTile(
                leading: Icon(Icons.star),
                title: Text("Grafico 1"),
                subtitle: Text("Grafico de Barras"),
                trailing: Icon(Icons.arrow_forward),
                onTap: () {
                  debugPrint('toquei no drawer');
                  Navigator.pop(context);
                  Navigator.of(context).push(MaterialPageRoute(
                      builder: (BuildContext context) => Grafica1()));
                },
              ),
              ListTile(
                leading: Icon(Icons.star),
                title: Text("Grafico 2"),
                subtitle: Text("Grafico de Lineas"),
                trailing: Icon(Icons.arrow_forward),
                onTap: () {
                  debugPrint('toquei no drawer');
                  Navigator.pop(context);
                  Navigator.of(context).push(MaterialPageRoute(
                      builder: (BuildContext context) => Grafica2()));
                },
              ),
              ListTile(
                leading: Icon(Icons.star),
                title: Text("Grafico 3"),
                subtitle: Text("Grafico de Donas"),
                trailing: Icon(Icons.arrow_forward),
                onTap: () {
                  debugPrint('toquei no drawer');
                  Navigator.pop(context);
                  Navigator.of(context).push(MaterialPageRoute(
                      builder: (BuildContext context) => Grafica3()));
                },
              ),
              ListTile(
                leading: Icon(Icons.account_circle),
                title: Text("Perfil"),
                subtitle: Text("Perfil do usuário..."),
                trailing: Icon(Icons.arrow_forward),
                onTap: () {
                  Navigator.pop(context);
                },
              ),
            ],
          ),
        ),
      );
  }
}