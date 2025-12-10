import { supabase } from './supabase-config.js'

// Obtener todas las mascotas
export const getMascotas = async () => {
  try {
    const { data, error } = await supabase
      .from('mascotas')
      .select('*')
      .eq('disponible', true)
      .order('created_at', { ascending: false })
    
    if (error) throw error
    return data
  } catch (error) {
    console.error('Error obteniendo mascotas:', error)
    return []
  }
}

// Filtrar mascotas por especie
export const filtrarMascotas = async (especie) => {
  try {
    let query = supabase
      .from('mascotas')
      .select('*')
      .eq('disponible', true)
    
    if (especie) {
      query = query.eq('especie', especie)
    }
    
    const { data, error } = await query
    if (error) throw error
    return data
  } catch (error) {
    console.error('Error filtrando mascotas:', error)
    return []
  }
}

// Obtener una mascota por ID
export const getMascotaById = async (id) => {
  try {
    const { data, error } = await supabase
      .from('mascotas')
      .select('*')
      .eq('id', id)
      .single()
    
    if (error) throw error
    return data
  } catch (error) {
    console.error('Error obteniendo mascota:', error)
    return null
  }
}