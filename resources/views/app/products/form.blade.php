<div class="form-group"><label>Nome</label><input name="name" class="form-control" value="{{ old('name',$product->name ?? '') }}" required></div>
<div class="form-group"><label>Código</label><input name="code" class="form-control" value="{{ old('code',$product->code ?? '') }}"></div>
<div class="form-group"><label>Descrição</label><textarea name="description" class="form-control">{{ old('description',$product->description ?? '') }}</textarea></div>
<div class="form-group"><label>Preço</label><input name="price" step="0.01" type="number" class="form-control" value="{{ old('price',$product->price ?? '') }}" required></div>
<div class="checkbox"><label><input type="checkbox" name="active" value="1" {{ old('active',$product->active ?? true) ? 'checked' : '' }}> Ativo</label></div>
