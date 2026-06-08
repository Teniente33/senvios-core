public function rules(): array
{
return [

'amount' => [
'required',
'numeric',
'min:100'
],

'reference' => [
'nullable',
'string',
'max:255'
],

'receipt_file' => [
'nullable',
'file',
'mimes:jpg,jpeg,png,pdf',
'max:5120'
],

'notes' => [
'nullable',
'string'
]

];
}
