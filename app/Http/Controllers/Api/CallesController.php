<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class CallesController extends Controller
{
    public function getStreets(Request $request)
    {
        // Obtener los datos de latitud y longitud del cuerpo de la solicitud
        $lat = $request->input('lat');
        $lon = $request->input('lon');

        // Verificar si latitud y longitud están presentes
        if (!$lat || !$lon) {
            return response()->json(['error' => 'Latitud y longitud son necesarias'], 400);
        }

        $client = new Client();

        $overpassUrl = 'http://overpass-api.de/api/interpreter';
        $query = '[out:json];way(around:100,' . $lat . ',' . $lon . ')[highway];(._;>;);out;';

        try {
            // Realizar la solicitud POST a Overpass API
            $response = $client->post($overpassUrl, [
                'body' => http_build_query(['data' => $query])
            ]);

            // Decodificar la respuesta JSON
            $data = json_decode($response->getBody(), true);

            // Obtener los nombres de las calles sin repetición
            $streets = [];
            foreach ($data['elements'] as $element) {
                if ($element['type'] == 'way' && 
            isset($element['tags']) && 
            isset($element['tags']['name']) &&
            $element['tags']['name'] !== null) {
            $streets[] = $element['tags']['name'];
        }
            }

            // Eliminar calles duplicadas y reindexar el array
            $uniqueStreets = array_values(array_unique($streets));

            // Retornar la respuesta JSON sin calles duplicadas
            return response()->json(['Calles Principales' => $uniqueStreets]);
        } catch (\Exception $e) {
            // Manejar errores de solicitud
            return response()->json(['error' => 'Error al obtener datos de la API'], 500);
        }
    }


    public function getZone(Request $request)
    {
        $lat = $request->input('lat');
        $lon = $request->input('lon');
        if (!$lat || !$lon) {
            return response()->json(['error' => 'Latitud y longitud son necesarias'], 400);
        }
        //Quitar en produccion error referente al certificado ssl en el servidor
        $client = new Client(['verify' => false]);
        $url = 'https://services9.arcgis.com/WR0heBS35BiLFAuA/ArcGIS/rest/services/capa_zonas_consolidado/FeatureServer/0/query';
        
        $response = $client->get($url, [
            'query' => [
                'geometry' => json_encode(['x' => $lon, 'y' => $lat, 'spatialReference' => ['wkid' => 4326]]),
                'geometryType' => 'esriGeometryPoint',
                'spatialRel' => 'esriSpatialRelIntersects',
                'outFields' => 'Asociació',
                'returnGeometry' => 'false',
                'featureEncoding' => 'esriDefault',
                'multipatchOption' => 'xyFootprint',
                'f' => 'pjson'
            ]
        ]);

        if ($response->getStatusCode() == 200) {
            $responseData = json_decode($response->getBody(), true);
            $zona = $responseData['features'][0]['attributes']['Asociació'] ?? 'No data';

            return response()->json([
                'zona' => $zona
            ]);
        } else {
            return response()->json([
                'error' => 'Error: ' . $response->getStatusCode()
            ], $response->getStatusCode());
        }
    }
}