<?php
Koshkil::Uses ( "sys.web.TWidget" );
class TWordsearch extends TWidget {

    private function wordLength($word) {
        $l=0;
        for($i = 0; $i<strlen($word); $i++) {
            $letra = substr($word, $i, 1);
            if($letra == '&') {
                while(substr($letra,-1)!=";") {
                    $i++;
                    $letra .= substr($word, $i, 1);
                }
                $l++;
            } else {
                $l++;
            }
        }
        return $l;
    }
    public function run() {
        $matrix=[];
        for($r=0; $r<10; $r++) {
            for($c=0; $c<10; $c++) {
                $idx = ($r*10) + $c;
                $matrix[$idx] = ["texto"=>chr(random_int(ord('a'),ord('z')))];
            }
        }
        $words = explode(" ",$this->parameters['text']);
        $r = 0;
        $n = 0;
        $offset = intVal(((10 - count($words)) / 2) - 1);
        if ($offset < 0) {
            $offset = 0;
        }
        foreach($words as $word) {
            $c = random_int(0,10-$this->wordLength($word));
            for($i = 0; $i<strlen($word); $i++) {
                $idx = (($r + $offset)*10) + $c;
                $letra = substr($word, $i, 1);
                if($letra == '&') {
                    while(substr($letra,-1)!=";") {
                        $i++;
                        $letra .= substr($word, $i, 1);
                    }
                }
                $matrix[$idx] = [
                    'class' => 'wordsearch letter l' . $n,
                    'delay' => ($r == 0 && $n == 0) ? 1500 : 400,
                    'texto' => $letra
                ];
                $c++;
                $n++;
            }
            $r += 2;
        }
        $this->view->assign('letras', $matrix);
        $this->view->assign("usuario",Koshkil::$controller->usuario);

    }
}
