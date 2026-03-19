// Type correspondant aux entités SQL (sans DTO)
import type { TeamWithScore } from '~/types/front/Match'

export type MatchAcc = {
  id: number
  team1Id?: number
  team2Id?: number
  team1Point?: number
  team2Point?: number
  idTournament: number
  idRound?: number
}


