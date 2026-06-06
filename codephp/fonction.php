<? function coupertexte($texte,$limite){
    if(mb_strlen($texte) > $limite){
        return mb_substr($texte,0,$limite). "...";
    }else{
        return $texte;
    }
}
?>