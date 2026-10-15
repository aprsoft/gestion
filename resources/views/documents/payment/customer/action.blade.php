<div class="d-inline-block px-2"><input type="checkbox" name="document_id[]" monto="{{$documents->sumaTotal()}}" class="check_montos" value="{{$documents->id}}"></div>
<div class="d-inline-block"><a href="{{route('documents.show',$documents->id)}}"  class="btn btn- btn-success btn-xsmall "><i class="fa-solid fa-eye"></i></a></div>

