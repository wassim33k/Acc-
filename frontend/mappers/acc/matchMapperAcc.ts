import type { MatchAcc } from '~/types/acc/MatchAcc'
import type { Match } from '~/types/front/Match'


export function matchAccToDTO(match: Match): MatchAcc {
  return <MatchAcc>{
    id: match.id,
    team1Id: match.team_one?.id,
    team1Point: match.team_one?.score,
    team2Id: match.team_two?.id,
    team2Point: match.team_two?.score,
  }
}

import type { Team } from '~/types/front/Team'
import { round } from '@floating-ui/utils'

export function matchToDomain(
  match: MatchAcc,
  teams: Team[] = [],
): Match {
  const team1 = teams.find((teamName) => teamName.id === match.team1Id)
  const team2 = teams.find((teamName) => teamName.id === match.team2Id)

  return {
    id: match.id,
    round_id: match.idRound!,
    team_one: {
      id: match.team1Id,
      name: team1?.name || 'En attente',
      score: match.team1Point!,
      elo_score: team1?.elo_score || 0,
    },
    team_two: {
      id: match.team2Id,
      name: team2?.name || 'En attente',
      score: match.team2Point!,
      elo_score: team2?.elo_score || 0,
    },
  }
}
