<?php

namespace App\Lib\Traits;

/**
 * Trait ScoreTrait
 * @package App\Lib\Traits
 */
trait ScoreTrait
{

    /**
     * @return mixed
     */
	public function getScoreAttribute()
	{
		if (!isset($this->attributes['score_1']) || !isset($this->attributes['score_2']) ||
			!isset($this->attributes['score_2']) || !isset($this->attributes['score_4']) ||
			!isset($this->attributes['score_5'])) {
			$this->attributes['score'] = null;
		} else {
			$this->attributes['score'] = 0;

			$count = 0;
			$sum = 0;
			for ($i = 1; $i <= 5; $i++) {
				$count += $this->attributes['score_' . $i];
				$sum += $this->attributes['score_' . $i] * $i;
			}

			if ($count === 0) {
				$this->attributes['score'] = null;
			} else {
				$this->attributes['score'] = round($sum / $count, 1);
			}
		}

		return $this->attributes['score'];
	}

    /**
     * @return |null
     */
	public function getScoreCountAttribute()
	{
		if (!isset($this->attributes['score_1']) || !isset($this->attributes['score_2']) ||
			!isset($this->attributes['score_2']) || !isset($this->attributes['score_4']) ||
			!isset($this->attributes['score_5'])) {
			return null;
		}

		$count = 0;
		for ($i = 1; $i <= 5; $i++) {
			$count += $this->attributes['score_' . $i];
		}
		$this->attributes['score_count'] = $count;

		return $this->attributes['score_count'];
	}

    /**
     *
     */
	public function recalculateScores()
	{
		for ($i = 1; $i <= 5; $i++) {
			$this->attributes['score_' . $i] = 0;
		}

		foreach ($this->comments as $comment) {
			if (!$comment->parent_id && $comment->status == 'p') {
				$this->attributes['score_' . $comment->score]++;
			}
		}

		unset($this->attributes['score']);
		unset($this->attributes['score_count']);

		$this->save();
	}

    /**
     *
     */
	public function calculateScoresPercent()
	{
		if (!isset($this->attributes['score_1']) || !isset($this->attributes['score_2']) ||
			!isset($this->attributes['score_2']) || !isset($this->attributes['score_4']) ||
			!isset($this->attributes['score_5'])) {
			return;
		}

		$max = 1;
		for ($i = 1; $i <= 5; $i++) {
			if ($this->attributes['score_' . $max] < $this->attributes['score_' . $i]) {
				$max = $i;
			}
		}

		for ($i = 1; $i <= 5; $i++) {
			if ($this->attributes['score_' . $max]) {
				$this->attributes['score_' . $i . '_percent'] =
					(round($this->attributes['score_' . $i] / $this->attributes['score_' . $max], 2)) * 100;
			} else {
				$this->attributes['score_' . $i . '_percent'] = 0;
			}
		}
	}

}
