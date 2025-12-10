import { supabase } from './supabase-config.js'

// Registrar usuario
export const registrarUsuario = async (email, password, datosUsuario) => {
  try {
    const { user, error } = await supabase.auth.signUp({
      email,
      password,
    })
    
    if (error) throw error
    
    // Guardar datos adicionales del usuario
    if (user) {
      const { error: profileError } = await supabase
        .from('perfiles')
        .insert([{ 
          id: user.id, 
          ...datosUsuario 
        }])
      
      if (profileError) throw profileError
    }
    
    return user
  } catch (error) {
    console.error('Error registrando usuario:', error)
    throw error
  }
}

// Iniciar sesión
export const iniciarSesion = async (email, password) => {
  try {
    const { user, error } = await supabase.auth.signIn({
      email,
      password,
    })
    
    if (error) throw error
    return user
  } catch (error) {
    console.error('Error iniciando sesión:', error)
    throw error
  }
}

// Cerrar sesión
export const cerrarSesion = async () => {
  try {
    const { error } = await supabase.auth.signOut()
    if (error) throw error
  } catch (error) {
    console.error('Error cerrando sesión:', error)
    throw error
  }
}