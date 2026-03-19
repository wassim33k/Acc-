import type { RoundAcc } from '~/types/acc/RoundAcc'
import type { Round } from '~/types/front/Round'
import type { MatchAcc } from '~/types/acc/MatchAcc'
import type { Match, TeamWithScore } from '~/types/front/Match'

export function roundAccToDTO(round: Round): RoundAcc {
  return <RoundAcc>{
    id: round.id,
    name: round.name,
    matchIds: round.matches?.map((match) => match.id) || [],
  }
}

export function roundToDomain(round: RoundAcc, allMatches: Match[]): Round {
  return <Round>{
    id: round.id,
    name: round.name,
    matches: (round.matchIds ?? []).map((matchId) => {

      const foundMatch = allMatches.find((match) => Number(match.id) === Number(matchId))

      if (foundMatch) {
        return foundMatch
      }

      return {
        id: matchId,
        team_one: { id: 0, name: 'En attente', score: 0, elo_score: 0 },
        team_two: { id: 0, name: 'En attente', score: 0, elo_score: 0 },
      }
    }),
  }
}
