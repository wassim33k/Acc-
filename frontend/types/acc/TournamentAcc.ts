import { Games } from '~/types/front/Tournament'

// Type correspondant aux entités SQL (sans DTO)
export type TournamentPost = {
  id?: number
  name: string // String ou null car DEFAULT NULL dans la BDD
  game: Games
  image: File
  teamCount: number
}

// Le type "Domaine"
export type TournamentAcc = TournamentPost & {
  status?: StatusAcc
}

export type StatusAcc = 'In progress' | 'Archived'

