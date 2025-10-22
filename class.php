<?php
abstract class categoria{
    abstract public function getmycategory();
}


class attualità extends categoria{
    public function getmycategory(){
        return "Attualità \n";
    }
}

class gossip extends categoria{
    public function getmycategory(){
        return "gossip \n";
    }
}
class storia extends categoria{
    public function getmycategory(){
        echo "storia \n";
    }
}
class sport extends categoria{
    public function getmycategory(){
        echo "sport \n";
    }
}

$sport = new sport();
echo $sport->getmycategory();




?>