import { supabase } from './supabase-config.js'

// Obtener todos los productos
export const getProductos = async () => {
  try {
    const { data, error } = await supabase
      .from('productos')
      .select('*')
      .eq('activo', true)
      .order('created_at', { ascending: false })
    
    if (error) throw error
    return data
  } catch (error) {
    console.error('Error obteniendo productos:', error)
    return []
  }
}

// Filtrar productos por categoría
export const filtrarProductos = async (categoria) => {
  try {
    let query = supabase
      .from('productos')
      .select('*')
      .eq('activo', true)
    
    if (categoria) {
      query = query.eq('categoria', categoria)
    }
    
    const { data, error } = await query
    if (error) throw error
    return data
  } catch (error) {
    console.error('Error filtrando productos:', error)
    return []
  }
}