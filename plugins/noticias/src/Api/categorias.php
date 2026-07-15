<?php
Koshkil::uses('sys.web.Rest.RestProvider');
Koshkil::UsesModel('noticias.noticias');
Koshkil::UsesModel('noticias.categorias');

class CategoriasApiController extends RestProvider {

    public function obtenerCategorias() {
        $request=Configure::read('Api.Request.Parameters');
        $apiUser=Configure::read('Api.Login.User');

        $parent=$request["parent"];
        $qbCategorias=TMCategorias::alias('c')->mainLanguage('c')
            ->belongsToUser($apiUser['usr_codigo'],'c')
            ->where('cat_parent',$parent)
            ->select('c.*')
            ;
        if ($request["only_with_news"]) {
            $sqlBlogQty=TMNoticias::alias('n')->mainLanguage('n')
                ->noCalcRows()
                ->select("count(not_codigo)")
                ->where("n.cat_codigo=c.cat_codigo")
                ->where('n.not_estado','1')
                ->compile();
            $qbCategorias->select("({$sqlBlogQty}) as news_number");
        }


        $retVal = array (
			"category" => array ()
		);
		foreach($qbCategorias->get() as $categoria) {
            $categoriaTraducida=$categoria;
            if ($request["language"]) {
                $categoriaTraducida=$categoria->translation($request["language"]);
            }
            $category=[
                "category_id" => $categoria->cat_codigo,
                "category_name" => $categoriaTraducida->cat_nombre,
                "category_url" => $categoriaTraducida->cat_url,
                "news" => $categoria->news_number,
                "only_with_news"=>$request["only_with_news"],
                "children"=>[]
            ];
            if ($request["only_with_news"]) {
                $subcategorias=$categoria->childrenWithNews();
            } else {
                $subcategorias=$categoria->children();
            }
            foreach($subcategorias as $subcategoria) {
                $subCategoriaTraducida=$subcategoria;
                if ($request["language"]) {
                    $subCategoriaTraducida=$subcategoria->translation($request["language"]);
                }
                $category["children"][]=[
                    "category_id" => $subcategoria->cat_codigo,
                    "category_name" => $subCategoriaTraducida->cat_nombre,
                    "category_url" => $subCategoriaTraducida->cat_url,
                ];
            }
            if ($request["only_with_news"]) {
                if  (intval($categoria->news_number)>0 || !empty($category["children"])) {
                    $category["fulfills_condition"]=1;
                    $retVal ["category"] [] = $category;
                }
            } else {
                $retVal ["category"] [] = $category;
            }
		}

		return $retVal;
    }

}