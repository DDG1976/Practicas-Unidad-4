import 'package:flutter/material.dart';
//import 'package:prac1_flutter_parc3/widget/Grafica.dart';
import 'package:prac1_flutter_parc3/widget/NavBar.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  // This widget is the root of your application.
  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      home: Navbar(),
    );
  }
}