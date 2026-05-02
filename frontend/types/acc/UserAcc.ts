// Type correspondant aux entités SQL (sans DTO)
export type UserEntity = {
  id: number
  email: string | null // String ou null car DEFAULT NULL dans la BDD
  name: string | null // pareille
}

// Le type "Domaine"
export type User = {
  id: number
  email: string
  username: string
}
