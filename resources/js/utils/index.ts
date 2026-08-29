export function formatDate(data:string|null){
    if(!data)return
    return new Intl.DateTimeFormat('es-MX',{
        day: 'numeric',
        month: 'long',
        year: 'numeric' 
    }).format(new Date(data))
}
export function formatCurrency(amount:number){
    return new Intl.NumberFormat('es-US',{style:'currency',currency:'USD'}).format(amount)
}