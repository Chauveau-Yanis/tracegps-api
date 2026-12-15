<?php 

// Projet TraceGPS 

// Fichier : modele/Trace.php 

// Rôle : la classe Trace représente une trace ou un parcours 

// Dernière mise à jour : 9/7/2021 par dP 

 

include_once ('PointDeTrace.php'); 

 

class Trace 

{ 
    // ------------------------------------- 

// --- Attributs privés de la classe --- 

// -------------------------------------  

 

private $id; // identifiant de la trace 

private $dateHeureDebut; // date et heure de début 

private $dateHeureFin; // date et heure de fin 

private $terminee; // true si la trace est terminée, false sinon 

private $idUtilisateur; // identifiant de l'utilisateur ayant créé la trace 

private $lesPointsDeTrace; // la collection (array) des objets PointDeTrace formant la trace

// -------------------- 

// --- Constructeur --- 

// -------------------- 

 

public function __construct($unId, $uneDateHeureDebut, $uneDateHeureFin, $terminee, $unIdUtilisateur) 

{ 

   $this->id=$unId;
   $this->dateHeureDebut = ($uneDateHeureDebut != null)
    ? new DateTime($uneDateHeureDebut)
    : null;

    $this->dateHeureFin = ($uneDateHeureFin != null)
    ? new DateTime($uneDateHeureFin)
    : null;
   $this->terminee=$terminee;
   $this->idUtilisateur=$unIdUtilisateur;
   $this->lesPointsDeTrace = [];

}
// -------------------------- 

// --- Getters et Setters --- 

// -------------------------- 

 

public function getId() {return $this->id;} 

public function setId($unId) {$this->id = $unId;} 

 

public function getDateHeureDebut() {return $this->dateHeureDebut;} 

public function setDateHeureDebut($uneDateHeureDebut) {$this->dateHeureDebut = $uneDateHeureDebut;} 

 

public function getDateHeureFin() {return $this->dateHeureFin;} 

public function setDateHeureFin($uneDateHeureFin) {$this->dateHeureFin= $uneDateHeureFin;} 

 

public function getTerminee() {return $this->terminee;} 

public function setTerminee($terminee) {$this->terminee = $terminee;} 

 

public function getIdUtilisateur() {return $this->idUtilisateur;} 

public function setIdUtilisateur($unIdUtilisateur) {$this->idUtilisateur = $unIdUtilisateur;} 

 

public function getLesPointsDeTrace() {return $this->lesPointsDeTrace;} 

public function setLesPointsDeTrace($lesPointsDeTrace) {$this->lesPointsDeTrace = $lesPointsDeTrace;} 

// Fournit une chaine contenant toutes les données de l'objet 

public function toString() { 

   $msg = "Id : " . $this->getId() . "<br>"; 

   $msg .= "Utilisateur : " . $this->getIdUtilisateur() . "<br>"; 

   if ($this->getDateHeureDebut() != null) { 

      $msg .= "Heure de début : " . $this->getDateHeureDebut()->format('Y-m-d H:i:s') . "<br>"; 

   } 

   if ($this->getTerminee()) { 

      $msg .= "Terminé
e : Oui <br>";  
   } 

   else { 

      $msg .= "Terminée : Non <br>"; 

   } 

   $msg .= "Nombre de points : " . $this->getNombrePoints() . "<br>"; 

   if ($this->getNombrePoints() > 0) {  

      if ($this->getDateHeureFin() != null) { 

         $msg .= "Heure de fin : " . $this->getDateHeureFin()->format('Y-m-d H:i:s') . "<br>"; 

      } 

      $msg .= "Durée en secondes : " . $this->getDureeEnSecondes() . "<br>"; 

      $msg .= "Durée totale : " . $this->getDureeTotale() . "<br>"; 

      $msg .= "Distance totale en Km : " . $this->getDistanceTotale() . "<br>";
      $msg .= "Dénivelé en m : " . $this->getDenivele() . "<br>"; 

      $msg .= "Dénivelé positif en m : " . $this->getDenivelePositif() . "<br>"; 

      $msg .= "Dénivelé négatif en m : " . $this->getDeniveleNegatif() . "<br>"; 

      $msg .= "Vitesse moyenne en Km/h : " . $this->getVitesseMoyenne() . "<br>"; 

      $msg .= "Centre du parcours : " . "<br>"; 

      $msg .= " - Latitude : " . $this->getCentre()->getLatitude() . "<br>"; 

      $msg .= " - Longitude : " . $this->getCentre()->getLongitude() . "<br>"; 

      $msg .= " - Altitude : " . $this->getCentre()->getAltitude() . "<br>"; 

   } 

   return $msg; 

}
public function getNombrePoints(){
    return sizeof($this->lesPointsDeTrace);
}
public function getCentre(){
    $lesPointsDeTrace=$this->getLesPointsDeTrace();
    $longMax=$lesPointsDeTrace[0]->getLongitude();
    $latiMax=$lesPointsDeTrace[0]->getLatitude();
    $longMin=$lesPointsDeTrace[0]->getLongitude();
    $latiMin=$lesPointsDeTrace[0]->getLatitude();
    for ($i=0;$i<$this->getNombrePoints();$i++){
    $pointSelect = ($lesPointsDeTrace[$i]);
            if ($pointSelect->getLongitude() > $longMax)
    {
        $longMax = $pointSelect->getLongitude();
    }
    if ($pointSelect->getLongitude() < $longMin)
    {
        $longMin = $pointSelect->getLongitude();
    }
    if ($pointSelect->getLatitude() > $latiMax)
    {
        $latiMax = $pointSelect->getLatitude();
    }
    if ($pointSelect->getLatitude() < $latiMin)
    {
        $latiMin = $pointSelect->getLatitude();
    }

    }
    $latMoy=($latiMax+$latiMin)/ 2;
    $longMoy=($longMax+$longMin)/ 2;
    $pointCentre = new Point($latMoy, $longMoy, 0);
    return $pointCentre;
}
public function  getDenivele()
{
    $lesPointsDeTrace = $this->getLesPointsDeTrace();
    
    if ($this->getNombrePoints() == 0)
    {
        return 0;
    }
    $altiMax= ($lesPointsDeTrace[0])->getAltitude();
    $altiMin = ($lesPointsDeTrace[0])->getAltitude();
    for ($i = 1; $i < $this->getNombrePoints(); $i++)
    {
       
        $pointSelect = ($lesPointsDeTrace[$i]);
        if ($pointSelect->getAltitude() > $altiMax)
        {
            $altiMax = $pointSelect->getAltitude();
        }
        if ($pointSelect->getAltitude() < $altiMin)
        {
            $altiMin = $pointSelect->getAltitude();
        }
    }
    return $altiMax-$altiMin;
 }
public function getDureeEnSecondes()
{
    $lesPointsDeTrace = $this->getLesPointsDeTrace();
    if ($this->getNombrePoints() > 0){
        $dateMax = $this->getDateHeureFin();
        $dateMin = $this->getDateHeureDebut();
        
        $dureeDif = $dateMax->getTimestamp()-$dateMin->getTimestamp();
        return ( $dureeDif);
    }
    return 0;
}
 public function getDureeTotale()
 {
    $dureeEnSeconde = $this->getDureeEnSecondes();
    $heures = $dureeEnSeconde / 3600;
    $minutes = ($dureeEnSeconde % 3600) / 60;
    $secondes = $dureeEnSeconde % 60;
     return sprintf("%02d",$heures) . ":" . sprintf("%02d",$minutes) . ":" . sprintf("%02d",$secondes); 
 }
 public function getDistanceTotale()
{
    $distanceTotal=0;
    $lesPointsDeTrace = $this->getLesPointsDeTrace();
    if ($this->getNombrePoints() > 0)
    {
        for ($i=1;$i<$this->getNombrePoints();$i++){
        $premierPoint=$lesPointsDeTrace[$i-1];
        $deuxiemePoint= $lesPointsDeTrace[$i];
        $distanceTotal+=PointDeTrace::getDistance($premierPoint,$deuxiemePoint);
        
       }
        
        
        return $distanceTotal;
    }
    return 0;
}
public function getDenivelePositif()
{
    $lesPointsDeTrace = $this->getLesPointsDeTrace();
    $cumulAlti = 0;
    
    for ($i = 1; $i < $this->getNombrePoints(); $i++)
    {
        $pointArrivee = ($lesPointsDeTrace[$i]);
        $pointDepart = ($lesPointsDeTrace[$i-1]);
        if ($pointArrivee->getAltitude() >$pointDepart->getAltitude())
        {
            $cumulAlti += $pointArrivee->getAltitude() - $pointDepart->getAltitude();
        }
    }
    return $cumulAlti;
}
public function getDeniveleNegatif()
{
    $lesPointsDeTrace = $this->getLesPointsDeTrace();
   $cumulAlti = 0;

    for ($i = 1; $i < $this->getNombrePoints(); $i++)
    {
        $pointArrivee = ($lesPointsDeTrace[$i]);
        $pointDepart = ($lesPointsDeTrace[$i - 1]);
        if ($pointArrivee->getAltitude() < $pointDepart->getAltitude())
        {
            $cumulAlti += $pointDepart->getAltitude() - $pointArrivee->getAltitude();
        }
    }
    return $cumulAlti;
}
public function getVitesseMoyenne()
{
    $lesPointsDeTrace = $this->getLesPointsDeTrace();
    if ($this->getNombrePoints() == 0)
    {
        return 0;
    }
    $disTotale=$this->getDistanceTotale();
    $dureeTotale=$this->getDureeEnSecondes();
    $dureeHeure = $dureeTotale / 3600.0;
    return ($disTotale)/$dureeHeure;
}
public function ajouterPoint(PointDeTrace $pointAjouter)
{
    $lesPointsDeTrace = $this->getLesPointsDeTrace();

    if ($this->getNombrePoints() > 0)
    {
        $dernierPoint = $lesPointsDeTrace[$this->getNombrePoints() - 1];

        $tmpEntreLesDeux =
            strtotime($pointAjouter->getDateHeure())
            - strtotime($dernierPoint->getDateHeure());

        $pointAjouter->setTempsCumule(
            $dernierPoint->getTempsCumule() + $tmpEntreLesDeux
        );

        $pointAjouter->setDistanceCumulee(
            $dernierPoint->getDistanceCumulee()
            + PointDeTrace::getDistance($pointAjouter, $dernierPoint)
        );

        $tmpsEnHeure = $tmpEntreLesDeux / 3600.0;

        $pointAjouter->setVitesse(
            PointDeTrace::getDistance($pointAjouter, $dernierPoint)
            / $tmpsEnHeure
        );
    }
    else
    {
        $pointAjouter->setTempsCumule(0);
        $pointAjouter->setDistanceCumulee(0);
        $pointAjouter->setVitesse(0);
    }

    $this->lesPointsDeTrace[] = $pointAjouter;
}

public function viderListePoints()
{
    $this->lesPointsDeTrace=[];
}
// Fournit une chaine contenant toutes les données de l'objet 
}





  

