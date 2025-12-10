// Configuración de Supabase
import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2'

// Reemplaza con tus credenciales de Supabase
const SUPABASE_URL = 'https://nzivxplcmbswmdcvtxha.supabase.co'
const SUPABASE_ANON_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im56aXZ4cGxjbWJzd21kY3Z0eGhhIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjM5ODgwMjcsImV4cCI6MjA3OTU2NDAyN30.H4SRh1e-4WtpJU7PgxstZV2lzNUtMILLllnuhj1QY_o'

// Crear cliente de Supabase
export const supabase = createClient(SUPABASE_URL, SUPABASE_ANON_KEY)

// Verificar conexión
export const testConnection = async () => {
  try {
    const { data, error } = await supabase.from('mascotas').select('count')
    if (error) throw error
    console.log('✅ Conexión a Supabase exitosa')
    return true
  } catch (error) {
    console.error('❌ Error conectando a Supabase:', error)
    return false
  }
}