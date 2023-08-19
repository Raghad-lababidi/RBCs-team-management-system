<?php

namespace App\Services;
use App\Models\Document;
use App\Enums\DocumentTypeEnum;
use App\Services\FileService;

/**
 * Class DocumentService
 * @package App\Services
 */
class DocumentService
{
    public static function create($request)
    {
        $new_document_file = FileService::upload_file($request->file('file'), 'documents');
       
        $document = Document::create([
            'name' => $request->name,
            'grant_date' => $request->grant_date,
            'type' => DocumentTypeEnum::getStatus($request->type),
            'file' => $new_document_file,
            'user_id' => $request->user_id,   
        ]);

        return $document;
    } 

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $documents = Document::with(['user' => function ($query) {
            $query->select('id', 'ar_full_name','uuid');
        }]);

        if(isset($request->search)){
        $search_keyword = $request->search;
        $documents->whereHas('user', function ($query)use($search_keyword){
                $query->where('uuid', 'LIKE', $search_keyword )
                ->orwhere('ar_full_name', 'LIKE', '%' . $search_keyword . '%'); 
            });
        } 

        if(isset($request->type)){  
            $documents->where('type',$request->type);
        }
        if(isset($request->year)){  
            $documents->whereYear('grant_date',$request->year);
        }
        if(isset($request->sort_order)){
            $documents->orderBY('grant_date',$request->sort_order);
        }
       
        $documents = $documents->paginate($per_page);
        $data = $documents;

        return $data;
    }
}
